<?php
// Gamification Helper Functions

class Gamification
{
    private $pdo;
    private $user_id;

    public function __construct($pdo, $user_id)
    {
        $this->pdo = $pdo;
        $this->user_id = $user_id;
        $this->initializeUser();
    }

    private function initializeUser()
    {
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO user_gamification (user_id) VALUES (?)");
        $stmt->execute([$this->user_id]);
    }

    public function addXP($amount, $reason = '')
    {
        $stmt = $this->pdo->prepare("UPDATE user_gamification SET total_xp = total_xp + ? WHERE user_id = ?");
        $stmt->execute([$amount, $this->user_id]);

        $this->checkLevelUp();
        $this->checkBadges();

        return $amount;
    }

    public function completeTask($priority = 'Moyenne')
    {
        $xp = [
            'Basse' => 10,
            'Moyenne' => 25,
            'Haute' => 50
        ];

        $stmt = $this->pdo->prepare("UPDATE user_gamification SET total_tasks_completed = total_tasks_completed + 1 WHERE user_id = ?");
        $stmt->execute([$this->user_id]);

        $earnedXP = $this->addXP($xp[$priority] ?? 25, 'Task completed');

        return $earnedXP;
    }

    public function completePomodoro($duration = 25)
    {
        $xp = 15;

        $stmt = $this->pdo->prepare("UPDATE user_gamification SET total_pomodoros = total_pomodoros + 1 WHERE user_id = ?");
        $stmt->execute([$this->user_id]);

        return $this->addXP($xp, 'Pomodoro completed');
    }

    public function updateStreak()
    {
        $stmt = $this->pdo->prepare("SELECT last_activity_date, streak_days FROM user_gamification WHERE user_id = ?");
        $stmt->execute([$this->user_id]);
        $data = $stmt->fetch();

        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        if ($data['last_activity_date'] == $yesterday) {
            // Continue streak
            $newStreak = $data['streak_days'] + 1;
        } elseif ($data['last_activity_date'] == $today) {
            // Already updated today
            return $data['streak_days'];
        } else {
            // Reset streak
            $newStreak = 1;
        }

        $stmt = $this->pdo->prepare("UPDATE user_gamification SET streak_days = ?, last_activity_date = ? WHERE user_id = ?");
        $stmt->execute([$newStreak, $today, $this->user_id]);

        // Bonus XP for streaks
        if ($newStreak >= 7) {
            $this->addXP(20, 'Weekly streak bonus');
        }

        return $newStreak;
    }

    private function checkLevelUp()
    {
        $stmt = $this->pdo->prepare("SELECT total_xp, current_level FROM user_gamification WHERE user_id = ?");
        $stmt->execute([$this->user_id]);
        $data = $stmt->fetch();

        $newLevel = floor(sqrt($data['total_xp'] / 100)) + 1;

        if ($newLevel > $data['current_level']) {
            $stmt = $this->pdo->prepare("UPDATE user_gamification SET current_level = ? WHERE user_id = ?");
            $stmt->execute([$newLevel, $this->user_id]);
            return true;
        }

        return false;
    }

    private function checkBadges()
    {
        $stmt = $this->pdo->prepare("SELECT badges, total_tasks_completed, total_pomodoros, streak_days, current_level FROM user_gamification WHERE user_id = ?");
        $stmt->execute([$this->user_id]);
        $data = $stmt->fetch();

        $badges = json_decode($data['badges'] ?? '[]', true) ?: [];
        $newBadges = [];

        // Check for new badges
        if ($data['current_level'] >= 10 && !in_array('kaiser', $badges)) {
            $newBadges[] = 'kaiser';
        }
        if ($data['streak_days'] >= 7 && !in_array('streak_master', $badges)) {
            $newBadges[] = 'streak_master';
        }
        if ($data['total_pomodoros'] >= 100 && !in_array('deep_worker', $badges)) {
            $newBadges[] = 'deep_worker';
        }
        if ($data['total_tasks_completed'] >= 50 && !in_array('task_master', $badges)) {
            $newBadges[] = 'task_master';
        }

        if (!empty($newBadges)) {
            $badges = array_merge($badges, $newBadges);
            $stmt = $this->pdo->prepare("UPDATE user_gamification SET badges = ? WHERE user_id = ?");
            $stmt->execute([json_encode($badges), $this->user_id]);
        }

        return $newBadges;
    }

    public function getStats()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM user_gamification WHERE user_id = ?");
        $stmt->execute([$this->user_id]);
        return $stmt->fetch();
    }
}
?>