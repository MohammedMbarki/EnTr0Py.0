</div>
</main>
</div>
<script src="assets/js/app.js?v=9"></script>
<!-- Scroll progress indicator -->
<script>
    window.addEventListener('scroll', () => {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        let indicator = document.getElementById('scrollIndicator');
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.id = 'scrollIndicator';
            indicator.className = 'scroll-indicator';
            document.body.appendChild(indicator);
        }
        indicator.style.width = scrolled + '%';
    });
</script>
</body>

</html>