<script>
    try {
        if (localStorage.getItem('cappias-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    } catch (error) {}
</script>
<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const updateThemeButtons = function () {
            document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
                const isDark = document.documentElement.classList.contains('dark');
                const icon = button.querySelector('i');
                button.setAttribute('aria-label', isDark ? 'Activar modo claro' : 'Activar modo oscuro');
                button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                button.title = isDark ? 'Activar modo claro' : 'Activar modo oscuro';
                if (icon) {
                    icon.classList.toggle('fa-moon', !isDark);
                    icon.classList.toggle('fa-sun', isDark);
                }
            });
        };
        document.addEventListener('click', function (event) {
            const button = event.target.closest('[data-theme-toggle]');
            if (!button) return;
            const isDark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('cappias-theme', isDark ? 'dark' : 'light'); } catch (error) {}
            updateThemeButtons();
        });
        updateThemeButtons();
    });
</script><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/partials/theme-head.blade.php ENDPATH**/ ?>