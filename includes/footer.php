</div>
</main>
</div>

<!-- Panneau de Personnalisation -->
<?php include 'includes/customization-panel.php'; ?>

<!-- Global Managers -->
<script src="assets/js/managers.js?v=1"></script>
<!-- i18n Translation System -->
<script src="assets/js/i18n.js?v=1"></script>

<!-- Scripts minimalistes -->
<script>
    // Toggle Sidebar
    function toggleSidebar() {
        document.body.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sidebar-collapsed', document.body.classList.contains('sidebar-collapsed'));
    }

    // Restore sidebar state
    if (localStorage.getItem('sidebar-collapsed') === 'true') {
        document.body.classList.add('sidebar-collapsed');
    }

    // App is dark mode only - no toggle needed

    // Keyboard shortcut: Ctrl+B pour toggle sidebar
    document.addEventListener('keydown', (e) => {
        if (e.ctrlKey && e.key === 'b') {
            e.preventDefault();
            toggleSidebar();
        }
    });
</script>
</body>

</html>