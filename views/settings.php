<?php
// Page Settings
?>
<div class="content-wrapper">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;"><i class="fas fa-cog"></i> Paramètres</h1>
        <p style="color: var(--text-muted);">Personnalisez votre expérience Life Organizer</p>
    </div>

    <div class="settings-container card"
        style="padding: 0; overflow: hidden; display: flex; flex-direction: column; min-height: 600px;">
        <div class="settings-tabs"
            style="display: flex; flex-wrap: wrap; border-bottom: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); overflow-x: auto;">
            <button class="settings-tab active" onclick="switchTab('lifeos')"
                style="padding: 0.875rem 1.25rem; background: none; border: none; color: var(--text-color); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s; font-size: 0.9rem; white-space: nowrap;">
                <i class="fas fa-heart"></i> Life OS
            </button>
            <button class="settings-tab" onclick="switchTab('balance')"
                style="padding: 0.875rem 1.25rem; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s; font-size: 0.9rem; white-space: nowrap;">
                <i class="fas fa-chart-pie"></i> Roue de l'Équilibre
            </button>
            <button class="settings-tab" onclick="switchTab('exams')"
                style="padding: 0.875rem 1.25rem; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s; font-size: 0.9rem; white-space: nowrap;">
                <i class="fas fa-graduation-cap"></i> Contrôles/Examens
            </button>
            <button class="settings-tab" onclick="switchTab('planning')"
                style="padding: 0.875rem 1.25rem; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s; font-size: 0.9rem; white-space: nowrap;">
                <i class="fas fa-calendar-week"></i> Planning Hebdo
            </button>
            <button class="settings-tab" onclick="switchTab('dashboard')"
                style="padding: 0.875rem 1.25rem; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s; font-size: 0.9rem; white-space: nowrap;">
                <i class="fas fa-columns"></i> Dashboard
            </button>
            <button class="settings-tab" onclick="switchTab('appearance')"
                style="padding: 0.875rem 1.25rem; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s; font-size: 0.9rem; white-space: nowrap;">
                <i class="fas fa-palette"></i> Apparence
            </button>
            <button class="settings-tab" onclick="switchTab('account')"
                style="padding: 0.875rem 1.25rem; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s; font-size: 0.9rem; white-space: nowrap;">
                <i class="fas fa-user"></i> Compte
            </button>
        </div>

        <div class="settings-content" style="padding: 2rem; flex: 1; overflow-y: auto;">

            <!-- Onglet Apparence -->
            <div id="tab-appearance" class="tab-pane active">
                <h3 style="margin-bottom: 1.5rem;">Thème & Couleurs</h3>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <div>
                        <h4 style="margin-bottom: 1rem; font-size: 1rem;">Presets</h4>
                        <div class="theme-presets"
                            style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 2rem;">
                            <button onclick="ThemeCustomizer.applyPreset('dark-pro')" class="btn-preset"
                                style="padding: 1rem; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; background: #0a0a0a; color: white; cursor: pointer;">
                                <div style="display: flex; gap: 5px; margin-bottom: 5px;">
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #7c3aed;">
                                    </div>
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #ec4899;">
                                    </div>
                                </div>
                                Dark Pro
                            </button>
                            <button onclick="ThemeCustomizer.applyPreset('light')" class="btn-preset"
                                style="padding: 1rem; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; background: #f8f9fa; color: #1a1a1a; cursor: pointer;">
                                <div style="display: flex; gap: 5px; margin-bottom: 5px;">
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #6366f1;">
                                    </div>
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #ec4899;">
                                    </div>
                                </div>
                                Light
                            </button>
                            <button onclick="ThemeCustomizer.applyPreset('solarized')" class="btn-preset"
                                style="padding: 1rem; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; background: #002b36; color: #839496; cursor: pointer;">
                                <div style="display: flex; gap: 5px; margin-bottom: 5px;">
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #268bd2;">
                                    </div>
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #2aa198;">
                                    </div>
                                </div>
                                Solarized
                            </button>
                            <button onclick="ThemeCustomizer.applyPreset('ocean')" class="btn-preset"
                                style="padding: 1rem; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; background: #0f172a; color: #e2e8f0; cursor: pointer;">
                                <div style="display: flex; gap: 5px; margin-bottom: 5px;">
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #0ea5e9;">
                                    </div>
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: #14b8a6;">
                                    </div>
                                </div>
                                Ocean
                            </button>
                        </div>

                        <h4 style="margin-bottom: 1rem; font-size: 1rem;">Couleurs Personnalisées</h4>
                        <div class="color-picker-group" style="display: flex; flex-direction: column; gap: 1rem;">
                            <label style="display: flex; justify-content: space-between; align-items: center;">
                                <span>Primaire</span>
                                <input type="color" id="primaryColor" value="#7c3aed"
                                    style="background: none; border: none; width: 40px; height: 40px; cursor: pointer;">
                            </label>
                            <label style="display: flex; justify-content: space-between; align-items: center;">
                                <span>Secondaire</span>
                                <input type="color" id="secondaryColor" value="#ec4899"
                                    style="background: none; border: none; width: 40px; height: 40px; cursor: pointer;">
                            </label>
                            <label style="display: flex; justify-content: space-between; align-items: center;">
                                <span>Accent</span>
                                <input type="color" id="accentColor" value="#f59e0b"
                                    style="background: none; border: none; width: 40px; height: 40px; cursor: pointer;">
                            </label>
                            <label style="display: flex; justify-content: space-between; align-items: center;">
                                <span>Mode</span>
                                <select id="themeMode"
                                    style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.1); color: var(--text-color); padding: 0.5rem; border-radius: 4px;">
                                    <option value="dark">Sombre</option>
                                    <option value="light">Clair</option>
                                </select>
                            </label>
                        </div>
                    </div>

                    <div class="preview-section"
                        style="background: var(--bg-color); padding: 1.5rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                        <h4 style="margin-bottom: 1rem;">Aperçu en direct</h4>
                        <button class="btn" style="margin-bottom: 1rem;">Bouton Primaire</button>
                        <div class="card"
                            style="padding: 1rem; margin-bottom: 1rem; border-left: 4px solid var(--secondary-color);">
                            <h5 style="color: var(--primary-color);">Titre de carte</h5>
                            <p style="font-size: 0.9rem; color: var(--text-muted);">Ceci est un texte de description
                                pour voir les couleurs.</p>
                        </div>
                        <span
                            style="background: var(--accent-color); color: black; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">Badge
                            Accent</span>
                    </div>
                </div>
            </div>

            <!-- Onglet Roue de l'Équilibre -->
            <div id="tab-balance" class="tab-pane" style="display: none;">
                <h3 style="margin-bottom: 1.5rem;">Configuration de la Roue de l'Équilibre</h3>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">
                    Configure comment ta roue de l'équilibre affiche tes domaines de vie. Les données sont
                    automatiquement calculées depuis le time tracking.
                </p>

                <div
                    style="background: rgba(124, 58, 237, 0.1); border-left: 3px solid var(--primary-color); padding: 1.5rem; border-radius: 8px;">
                    <h4 style="margin-bottom: 1rem;"><i class="fas fa-info-circle"></i> Comment ça marche</h4>
                    <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 0.75rem;">
                        <li><i class="fas fa-check" style="color: var(--primary-color); margin-right: 0.5rem;"></i> La
                            roue se base sur tes domaines de vie (Life OS)</li>
                        <li><i class="fas fa-check" style="color: var(--primary-color); margin-right: 0.5rem;"></i> Les
                            heures enregistrées dans le time tracking remplissent la roue</li>
                        <li><i class="fas fa-check" style="color: var(--primary-color); margin-right: 0.5rem;"></i> Tu
                            visualises l'équilibre de ta semaine</li>
                    </ul>
                </div>
            </div>

            <!-- Onglet Contrôles/Examens -->
            <div id="tab-exams" class="tab-pane" style="display: none;">
                <h3 style="margin-bottom: 1.5rem;">Gestion des Contrôles & Examens</h3>

                <!-- Formulaire d'ajout inline -->
                <div
                    style="background: rgba(124, 58, 237, 0.1); border: 1px solid rgba(124, 58, 237, 0.3); border-radius: 16px; padding: 2rem; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1.5rem;"><i class="fas fa-plus-circle"></i> Ajouter un Contrôle</h4>

                    <form id="examFormInline" onsubmit="addExamInline(event)" style="display: grid; gap: 1.5rem;">
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                            <div>
                                <label
                                    style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                                    <i class="fas fa-book"></i> Matière *
                                </label>
                                <input type="text" name="subject" required placeholder="Ex: Mathématiques"
                                    style="width: 100%; padding: 0.875rem; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
                            </div>

                            <div>
                                <label
                                    style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                                    <i class="fas fa-calendar"></i> Date du contrôle *
                                </label>
                                <input type="date" name="exam_date" required
                                    style="width: 100%; padding: 0.875rem; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
                            </div>
                        </div>

                        <div>
                            <label
                                style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-secondary);">
                                <i class="fas fa-align-left"></i> Description / Chapitres (optionnel)
                            </label>
                            <textarea name="description" rows="3"
                                placeholder="Ex: Chapitres 1 à 5, formules à réviser..."
                                style="width: 100%; padding: 0.875rem; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; resize: vertical; font-size: 1rem;"></textarea>
                        </div>

                        <div>
                            <button type="submit" class="btn"
                                style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); padding: 1rem 2rem; font-size: 1rem; width: 100%;">
                                <i class="fas fa-save"></i> Enregistrer le Contrôle
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Liste des examens -->
                <div>
                    <h4 style="margin-bottom: 1rem;"><i class="fas fa-list"></i> Mes Contrôles</h4>
                    <div id="exams-list">
                        <p style="color: var(--text-muted); text-align: center; padding: 3rem;">
                            <i class="fas fa-graduation-cap"
                                style="font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem;"></i>
                            Aucun contrôle enregistré. Remplis le formulaire ci-dessus pour commencer !
                        </p>
                    </div>
                </div>
            </div>

            <!-- Onglet Planning Hebdomadaire -->
            <div id="tab-planning" class="tab-pane" style="display: none;">
                <h3 style="margin-bottom: 1.5rem;">Planning Hebdomadaire</h3>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">
                    Remplis ton emploi du temps. Clique sur les cases pour éditer.
                </p>

                <div style="overflow-x: auto; margin: 0 -2rem; padding: 0 2rem;">
                    <table id="planning-table"
                        style="width: 100%; min-width: 900px; border-collapse: collapse; background: rgba(0,0,0,0.2); border-radius: 12px; overflow: hidden;">
                        <thead>
                            <tr style="background: rgba(124, 58, 237, 0.3);">
                                <th
                                    style="padding: 1.25rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; font-size: 1.1rem; min-width: 100px;">
                                    Heure</th>
                                <th
                                    style="padding: 1.25rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; font-size: 1.1rem;">
                                    Lundi</th>
                                <th
                                    style="padding: 1.25rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; font-size: 1.1rem;">
                                    Mardi</th>
                                <th
                                    style="padding: 1.25rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; font-size: 1.1rem;">
                                    Mercredi</th>
                                <th
                                    style="padding: 1.25rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; font-size: 1.1rem;">
                                    Jeudi</th>
                                <th
                                    style="padding: 1.25rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; font-size: 1.1rem;">
                                    Vendredi</th>
                                <th
                                    style="padding: 1.25rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; font-size: 1.1rem;">
                                    Samedi</th>
                            </tr>
                        </thead>
                        <tbody id="planning-body">
                            <?php
                            $hours = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
                            $days = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];

                            foreach ($hours as $hour):
                                ?>
                                <tr>
                                    <td
                                        style="padding: 1rem; border: 1px solid rgba(255,255,255,0.1); font-weight: 700; background: rgba(0,0,0,0.3); font-size: 1.05rem;">
                                        <?= $hour ?>
                                    </td>
                                    <?php foreach ($days as $day): ?>
                                        <td style="padding: 1rem; border: 1px solid rgba(255,255,255,0.1); cursor: pointer; transition: all 0.2s; min-height: 70px;"
                                            onclick="editPlanningCell(this, '<?= $hour ?>', '<?= $day ?>')"
                                            onmouseover="this.style.background='rgba(124, 58, 237, 0.15)'"
                                            onmouseout="if(!this.dataset.filled) this.style.background=''"
                                            data-hour="<?= $hour ?>" data-day="<?= $day ?>">
                                            <div class="planning-cell-content"
                                                style="min-height: 50px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 1rem;">
                                                <span style="opacity: 0.4; font-size: 1.5rem;">+</span>
                                            </div>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: flex-end;">
                    <button onclick="savePlanning()" class="btn"
                        style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color));">
                        <i class="fas fa-save"></i> Sauvegarder le Planning
                    </button>
                    <button onclick="clearPlanning()" class="btn"
                        style="background: rgba(239, 68, 68, 0.2); color: #EF4444;">
                        <i class="fas fa-trash"></i> Tout Effacer
                    </button>
                </div>
            </div>

            <!-- Onglet Dashboard -->
            <div id="tab-dashboard" class="tab-pane" style="display: none;">
                <h3 style="margin-bottom: 1.5rem;">Widgets & Disposition</h3>

                <div class="widgets-list"
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                    <label class="widget-toggle"
                        style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" value="stats" checked class="dashboard-widget-check">
                        <span>📊 Statistiques</span>
                    </label>
                    <label class="widget-toggle"
                        style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" value="challenges" checked class="dashboard-widget-check">
                        <span>🎯 Défis</span>
                    </label>
                    <label class="widget-toggle"
                        style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" value="balance" checked class="dashboard-widget-check">
                        <span>⚖️ Roue Équilibre</span>
                    </label>
                    <label class="widget-toggle"
                        style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" value="exams" checked class="dashboard-widget-check">
                        <span>⏰ Contrôles</span>
                    </label>
                    <label class="widget-toggle"
                        style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" value="gamification" checked class="dashboard-widget-check">
                        <span>🏆 Gamification</span>
                    </label>
                    <label class="widget-toggle"
                        style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                        <input type="checkbox" value="planning" class="dashboard-widget-check">
                        <span>📅 Planning</span>
                    </label>
                </div>
            </div>

            <!-- Onglet Life OS -->
            <div id="tab-lifeos" class="tab-pane" style="display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <div>
                        <h3 style="margin-bottom: 0.5rem;">Domaines de Vie</h3>
                        <p class="text-muted">Définis tes piliers (ex: Business, Famille, Deen...) qui apparaîtront
                            partout.</p>
                    </div>
                    <button class="btn" onclick="addLifeAreaModal()">
                        <i class="fas fa-plus"></i> Ajouter un domaine
                    </button>
                </div>

                <div id="lifeAreasList" class="grid"
                    style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem;">
                    <!-- Rempli par JS -->
                    <div class="card"
                        style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border-left: 4px solid #6366f1;">
                        <div
                            style="width: 40px; height: 40px; background: rgba(99, 102, 241, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6366f1;">
                            <i class="fas fa-code"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">Code</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">Objectif: 3h/sem</div>
                        </div>
                        <button class="btn-icon text-muted hover-text-danger"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>


            <!-- Onglet Account (Gestion de Profil) -->
            <div id="tab-account" class="tab-pane" style="display: none;">
                <h3 style="margin-bottom: 2rem; font-size: 1.5rem; font-weight: 700;">👤 Mon Profil</h3>

                <!-- Photo de Profil -->
                <div
                    style="background: var(--bg-tertiary); border: 2px solid var(--border-color); border-radius: 16px; padding: 2rem; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1.5rem; font-size: 1rem; font-weight: 600;">Photo de profil</h4>
                    <div style="display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;">
                        <div style="position: relative;">
                            <div id="profileAvatar"
                                style="width: 100px; height: 100px; border-radius: 50%; background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 800; color: white; box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3); overflow: hidden;">
                                <?php
                                $initials = 'U';
                                if (isset($_SESSION['username'])) {
                                    $names = explode(' ', $_SESSION['username']);
                                    $initials = strtoupper(substr($names[0], 0, 1));
                                    if (count($names) > 1) {
                                        $initials .= strtoupper(substr($names[1], 0, 1));
                                    }
                                }
                                echo $initials;
                                ?>
                            </div>
                            <label for="photoUpload"
                                style="position: absolute; bottom: 0; right: 0; width: 32px; height: 32px; border-radius: 50%; background: var(--accent-blue); display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: all 0.2s;">
                                <i class="fas fa-camera" style="color: white; font-size: 14px;"></i>
                            </label>
                            <input type="file" id="photoUpload" accept="image/*" style="display: none;"
                                onchange="previewPhoto(this)">
                        </div>
                        <div>
                            <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 0.75rem;">
                                Téléchargez une photo de profil.</p>
                            <p style="font-size: 12px; color: var(--text-muted);">JPG, PNG ou GIF. Max 2MB.</p>
                            <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                                <button onclick="document.getElementById('photoUpload').click()" class="btn"
                                    style="padding: 0.5rem 1rem; background: var(--gradient-primary); border: none; border-radius: 8px; color: white; font-weight: 600; cursor: pointer;">
                                    <i class="fas fa-upload" style="margin-right: 0.5rem;"></i> Changer
                                </button>
                                <button onclick="removePhoto()" class="btn"
                                    style="padding: 0.5rem 1rem; background: transparent; border: 2px solid var(--accent-red); border-radius: 8px; color: var(--accent-red); font-weight: 600; cursor: pointer;">
                                    <i class="fas fa-trash" style="margin-right: 0.5rem;"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations du Profil -->
                <div
                    style="background: var(--bg-tertiary); border: 2px solid var(--border-color); border-radius: 16px; padding: 2rem; margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1.5rem; font-size: 1rem; font-weight: 600;">Informations personnelles</h4>
                    <form id="profileForm" style="display: grid; gap: 1.5rem;">
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                            <div>
                                <label
                                    style="display: block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 600; color: var(--text-secondary);">Nom
                                    d'utilisateur</label>
                                <input type="text" id="profileUsername"
                                    value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>"
                                    style="width: 100%; padding: 0.85rem 1rem; border: 2px solid var(--border-color); border-radius: 10px; background: var(--bg-primary); font-size: 15px;">
                            </div>
                            <div>
                                <label
                                    style="display: block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 600; color: var(--text-secondary);">Email</label>
                                <input type="email" id="profileEmail"
                                    value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>"
                                    style="width: 100%; padding: 0.85rem 1rem; border: 2px solid var(--border-color); border-radius: 10px; background: var(--bg-primary); font-size: 15px;">
                            </div>
                        </div>
                        <div>
                            <label
                                style="display: block; margin-bottom: 0.5rem; font-size: 13px; font-weight: 600; color: var(--text-secondary);">Bio</label>
                            <textarea id="profileBio" rows="3" placeholder="Parlez-nous de vous..."
                                style="width: 100%; padding: 0.85rem 1rem; border: 2px solid var(--border-color); border-radius: 10px; background: var(--bg-primary); font-size: 15px; resize: vertical;"></textarea>
                        </div>
                        <button type="button" onclick="saveProfile()"
                            style="justify-self: start; padding: 0.85rem 2rem; background: var(--gradient-primary); border: none; border-radius: 10px; color: white; font-size: 15px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                            <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Sauvegarder
                        </button>
                    </form>
                </div>

                <!-- Sécurité -->
                <div
                    style="background: var(--bg-tertiary); border: 2px solid var(--border-color); border-radius: 16px; padding: 2rem;">
                    <h4 style="margin-bottom: 1.5rem; font-size: 1rem; font-weight: 600;">🔒 Sécurité</h4>
                    <div style="display: grid; gap: 1rem;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--bg-secondary); border-radius: 10px;">
                            <div>
                                <div style="font-weight: 600; margin-bottom: 4px;">Changer le mot de passe</div>
                                <div style="font-size: 12px; color: var(--text-muted);">Dernière modification: il y a 30
                                    jours</div>
                            </div>
                            <button onclick="showPasswordModal()"
                                style="padding: 0.5rem 1rem; background: var(--bg-tertiary); border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer; font-weight: 600;">
                                Modifier
                            </button>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--bg-secondary); border-radius: 10px;">
                            <div>
                                <div style="font-weight: 600; margin-bottom: 4px; color: var(--accent-red);">Supprimer
                                    le compte</div>
                                <div style="font-size: 12px; color: var(--text-muted);">Action irréversible</div>
                            </div>
                            <button
                                style="padding: 0.5rem 1rem; background: transparent; border: 2px solid var(--accent-red); border-radius: 8px; color: var(--accent-red); cursor: pointer; font-weight: 600;">
                                Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                // Photo Preview
                function previewPhoto(input) {
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const avatar = document.getElementById('profileAvatar');
                            avatar.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">`;
                            if (typeof ToastManager !== 'undefined') {
                                ToastManager.show('📸 Photo mise à jour !', 'success', 2000);
                            }
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }

                function removePhoto() {
                    const avatar = document.getElementById('profileAvatar');
                    const initials = '<?= $initials ?>';
                    avatar.innerHTML = initials;
                    document.getElementById('photoUpload').value = '';
                    if (typeof ToastManager !== 'undefined') {
                        ToastManager.show('Photo supprimée', 'info', 2000);
                    }
                }

                function saveProfile() {
                    const username = document.getElementById('profileUsername').value;
                    const email = document.getElementById('profileEmail').value;
                    const bio = document.getElementById('profileBio').value;

                    // TODO: Save to database via API
                    if (typeof ToastManager !== 'undefined') {
                        ToastManager.show('✅ Profil sauvegardé !', 'success', 3000);
                    }
                }

                function showPasswordModal() {
                    alert('Fonctionnalité de changement de mot de passe à venir !');
                }
            </script>

            <div
                style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: flex-end; gap: 1rem;">
                <button onclick="ThemeCustomizer.reset()" class="btn"
                    style="background: transparent; border: 1px solid rgba(255,255,255,0.2);">Réinitialiser</button>
                <button onclick="ThemeCustomizer.save()" class="btn">Enregistrer les modifications</button>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/theme-customizer.js"></script>
<script>
    function switchTab(tabId) {
        // Hide all tabs
        document.querySelectorAll('.tab-pane').forEach(pane => pane.style.display = 'none');
        document.querySelectorAll('.settings-tab').forEach(btn => {
            btn.classList.remove('active');
            btn.style.color = 'var(--text-muted)';
            btn.style.borderBottomColor = 'transparent';
        });

        // Show active tab
        document.getElementById('tab-' + tabId).style.display = 'block';

        // Activate button
        const activeBtn = document.querySelector(`button[onclick="switchTab('${tabId}')"]`);
        activeBtn.classList.add('active');
        activeBtn.style.color = 'var(--text-color)';
        activeBtn.style.borderBottomColor = 'var(--primary-color)';

        // Load Live Areas if tab is selected
        if (tabId === 'lifeos') {
            loadLifeAreas();
        }
    }

    // Life OS Logic
    async function loadLifeAreas() {
        const list = document.getElementById('lifeAreasList');
        list.innerHTML = '<p class="text-muted">Chargement...</p>';

        try {
            const response = await fetch('api/life_areas.php');
            const areas = await response.json();

            list.innerHTML = '';
            if (areas.length === 0) {
                list.innerHTML = '<p class="text-muted">Aucun domaine défini. Commencez par en ajouter un !</p>';
                return;
            }

            areas.forEach(area => {
                const card = document.createElement('div');
                card.className = 'card';
                card.style = `display: flex; align-items: center; gap: 1rem; padding: 1rem; border-left: 4px solid ${area.color}; background: rgba(255,255,255,0.03);`;

                card.innerHTML = `
                <div style="width: 40px; height: 40px; background: ${area.color}22; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: ${area.color}; flex-shrink: 0;">
                    <i class="fas ${area.icon}"></i>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600; font-size: 1.1rem;">${area.name}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-bullseye"></i> Objectif: ${area.target_weekly_minutes} min/sem
                    </div>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                     <button onclick='editLifeArea(${JSON.stringify(area)})' class="btn-icon" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1rem;"><i class="fas fa-pen"></i></button>
                     <button onclick="deleteLifeArea(${area.id})" class="btn-icon" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 1rem;"><i class="fas fa-trash"></i></button>
                </div>
            `;
                list.appendChild(card);
            });
        } catch (e) {
            console.error(e);
            list.innerHTML = '<p class="text-error">Erreur de chargement (Base de données non prête ?)</p>';
        }
    }

    function addLifeAreaModal(area = null) {
        const isEdit = !!area;
        const icons = ['fa-code', 'fa-dumbbell', 'fa-book-quran', 'fa-graduation-cap', 'fa-language', 'fa-bed', 'fa-briefcase', 'fa-paint-brush', 'fa-gamepad', 'fa-music', 'fa-utensils', 'fa-heart', 'fa-mosque', 'fa-laptop', 'fa-money-bill-wave'];

        // Generate icon grid
        let iconGridHtml = '<div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 0.5rem; margin-top: 0.5rem; max-height: 150px; overflow-y: auto;">';
        icons.forEach(icon => {
            const selected = (area && area.icon === icon) ? 'border: 2px solid var(--primary-color); background: rgba(255,255,255,0.1);' : 'border: 1px solid rgba(255,255,255,0.1);';
            iconGridHtml += `<div onclick="selectIcon(this, '${icon}')" style="padding: 0.5rem; text-align: center; cursor: pointer; border-radius: 8px; ${selected}"><i class="fas ${icon}"></i></div>`;
        });
        iconGridHtml += '</div><input type="hidden" name="icon" id="selectedIconInput" value="' + (area ? area.icon : 'fa-star') + '">';

        const content = `
        <form id="lifeAreaForm">
            ${isEdit ? `<input type="hidden" name="id" value="${area.id}">` : ''}
            
            <div class="form-group">
                <label style="display:block; margin-bottom:0.5rem; font-weight: 600;">Nom du Domaine</label>
                <input type="text" name="name" placeholder="Ex: Business" value="${area ? area.name : ''}" required>
            </div>
            
            <div class="form-group">
                <label style="display:block; margin-bottom:0.5rem; font-weight: 600;">Couleur</label>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <input type="color" name="color" value="${area ? area.color : '#6366f1'}" style="width: 50px; height: 40px; border: none; cursor: pointer;">
                    <span class="text-muted">La couleur qui apparaîtra partout</span>
                </div>
            </div>
            
            <div class="form-group">
                <label style="display:block; margin-bottom:0.5rem; font-weight: 600;">Icone</label>
                ${iconGridHtml}
            </div>

            <div class="form-group">
                <label style="display:block; margin-bottom:0.5rem; font-weight: 600;">Objectif Hebdo (minutes)</label>
                <input type="number" name="target_weekly_minutes" placeholder="Ex: 300" value="${area ? area.target_weekly_minutes : 0}">
                <small class="text-muted">Pour la gamification et la roue d'équilibre</small>
            </div>
            
            <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">
                <i class="fas fa-check"></i> ${isEdit ? 'Mettre à jour' : 'Créer'}
            </button>
        </form>
    `;

        ModalManager.create(isEdit ? 'Modifier Domaine' : 'Nouveau Domaine', content);

        // Add logic to handle selection inside modal
        window.selectIcon = function (el, icon) {
            document.querySelectorAll('#lifeAreaForm div[onclick]').forEach(d => {
                d.style.borderColor = 'rgba(255,255,255,0.1)';
                d.style.background = 'transparent';
            });
            el.style.borderColor = 'var(--primary-color)';
            el.style.background = 'rgba(255,255,255,0.1)';
            document.getElementById('selectedIconInput').value = icon;
        };

        document.getElementById('lifeAreaForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(e.target));

            try {
                const response = await fetch('api/life_areas.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const res = await response.json();
                if (res.success) {
                    ToastManager.show('Sauvegardé avec succès !', 'success');
                    ModalManager.close();
                    loadLifeAreas();
                } else {
                    ToastManager.show('Erreur: ' + res.error, 'error');
                }
            } catch (err) {
                ToastManager.show('Erreur de connexion', 'error');
            }
        });
    }

    function editLifeArea(area) {
        addLifeAreaModal(area);
    }

    async function deleteLifeArea(id) {
        if (!confirm('Supprimer ce domaine ? Les historiques resteront mais ne seront plus liés.')) return;

        try {
            const response = await fetch(`api/life_areas.php?id=${id}`, { method: 'DELETE' });
            if (response.ok) {
                ToastManager.show('Domaine supprimé', 'success');
                loadLifeAreas();
            }
        } catch (err) {
            ToastManager.show('Erreur lors de la suppression', 'error');
        }
    }

    // Initial load if tab is hash
    if (window.location.hash === '#lifeos') {
        switchTab('lifeos');
    }

    // === EXAMENS - Formulaire inline ===
    function addExamInline(e) {
        e.preventDefault();
        const formData = new FormData(e.target);

        const exams = JSON.parse(localStorage.getItem('exams') || '[]');
        exams.push({
            id: Date.now(),
            subject: formData.get('subject'),
            exam_date: formData.get('exam_date'),
            description: formData.get('description') || ''
        });
        localStorage.setItem('exams', JSON.stringify(exams));

        // Reset form
        e.target.reset();

        loadExams();
        ToastManager.show('✅ Contrôle ajouté !', 'success');
    }

    // === PLANNING EDITABLE ===
    function editPlanningCell(cell, hour, day) {
        const currentContent = cell.querySelector('.planning-cell-content').textContent.trim();
        const isEmpty = currentContent === '+' || currentContent === '';

        const input = prompt(`📅 Planning ${day.toUpperCase()} à ${hour}\n\nEntrez le cours/activité :`, isEmpty ? '' : currentContent);

        if (input !== null) {
            if (input.trim() === '') {
                // Clear cell
                cell.querySelector('.planning-cell-content').innerHTML = '<span style="opacity: 0.4; font-size: 1.5rem;">+</span>';
                cell.style.background = '';
                cell.dataset.filled = 'false';
            } else {
                // Fill cell
                cell.querySelector('.planning-cell-content').innerHTML = `<div style="font-weight: 600; color: var(--text-color); font-size: 0.95rem;">${input}</div>`;
                cell.style.background = 'rgba(124, 58, 237, 0.25)';
                cell.dataset.filled = 'true';
            }
        }
    }

    // Load planning on page load
    function loadPlanning() {
        fetch('api/get_planning.php')
            .then(res => res.json())
            .then(planningData => {
                if (planningData && typeof planningData === 'object') {
                    Object.keys(planningData).forEach(day => {
                        Object.keys(planningData[day]).forEach(hour => {
                            const cell = document.querySelector(`td[data-hour="${hour}"][data-day="${day}"]`);
                            if (cell) {
                                cell.querySelector('.planning-cell-content').innerHTML = `
                                    <div style="font-weight: 600; color: var(--text-color); font-size: 0.95rem;">${planningData[day][hour]}</div>
                                `;
                                cell.style.background = 'rgba(124, 58, 237, 0.25)';
                                cell.dataset.filled = 'true';
                            }
                        });
                    });
                }
            })
            .catch(err => console.error('Erreur chargement planning:', err));
    }

    function savePlanning() {
        const planningData = {};
        document.querySelectorAll('#planning-body tr').forEach(row => {
            row.querySelectorAll('td[data-hour]').forEach(cell => {
                const hour = cell.dataset.hour;
                const day = cell.dataset.day;
                const content = cell.querySelector('.planning-cell-content').textContent.trim();

                if (content !== '+' && content !== '') {
                    if (!planningData[day]) planningData[day] = {};
                    planningData[day][hour] = content;
                }
            });
        });

        // Save to database via API
        fetch('api/save_planning.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(planningData)
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    ToastManager.show('✅ Planning sauvegardé !', 'success');
                } else {
                    ToastManager.show('❌ Erreur de sauvegarde', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                ToastManager.show('❌ Erreur réseau', 'error');
            });
    }

    function clearPlanning() {
        if (confirm('Effacer tout le planning ?')) {
            document.querySelectorAll('#planning-body td[data-hour]').forEach(cell => {
                cell.querySelector('.planning-cell-content').innerHTML = '<i class="fas fa-plus-circle" style="opacity: 0.3;"></i>';
                cell.style.background = '';
            });
            localStorage.removeItem('planning_data');
            ToastManager.show('🗑️ Planning effacé', 'info');
        }
    }

    // === EXAMENS ===
    function addExamModal() {
        const content = `
            <form id="examForm" style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Matière</label>
                    <input type="text" name="subject" required placeholder="Ex: Mathématiques" style="width: 100%; padding: 0.75rem; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Date</label>
                    <input type="date" name="exam_date" required style="width: 100%; padding: 0.75rem; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Description (optionnel)</label>
                    <textarea name="description" rows="3" placeholder="Chapitres..." style="width: 100%; padding: 0.75rem; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white;"></textarea>
                </div>
                <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color));">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </form>
        `;

        ModalManager.create('Ajouter un Contrôle', content);

        setTimeout(() => {
            document.getElementById('examForm').addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(e.target);

                const exams = JSON.parse(localStorage.getItem('exams') || '[]');
                exams.push({
                    id: Date.now(),
                    subject: formData.get('subject'),
                    exam_date: formData.get('exam_date'),
                    description: formData.get('description')
                });
                localStorage.setItem('exams', JSON.stringify(exams));

                ModalManager.close('dynamic-modal');
                loadExams();
                ToastManager.show('✅ Contrôle ajouté !', 'success');
            });
        }, 100);
    }

    function loadExams() {
        const exams = JSON.parse(localStorage.getItem('exams') || '[]');
        const list = document.getElementById('exams-list');

        if (exams.length === 0) {
            list.innerHTML = '<p style="color: var(--text-muted); text-align: center; padding: 3rem;"><i class="fas fa-graduation-cap" style="font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem;"></i>Aucun contrôle enregistré. Remplis le formulaire ci-dessus !</p>';
        } else {
            list.innerHTML = exams.map(exam => `
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; border-left: 3px solid var(--accent-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div style="flex: 1;">
                            <h4 style="margin-bottom: 0.5rem;">${exam.subject}</h4>
                            <p style="color: var(--text-muted); font-size: 0.9rem;"><i class="fas fa-calendar"></i> ${new Date(exam.exam_date).toLocaleDateString('fr-FR')}</p>
                            ${exam.description ? `<p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.5rem;">${exam.description}</p>` : ''}
                        </div>
                        <button onclick="deleteExam(${exam.id})" class="btn" style="background: rgba(239, 68, 68, 0.2); color: #EF4444; padding: 0.5rem 1rem;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }
    }

    function deleteExam(id) {
        if (confirm('Supprimer ce contrôle ?')) {
            let exams = JSON.parse(localStorage.getItem('exams') || '[]');
            exams = exams.filter(e => e.id !== id);
            localStorage.setItem('exams', JSON.stringify(exams));
            loadExams();
            ToastManager.show('🗑️ Contrôle supprimé', 'info');
        }
    }
</script>