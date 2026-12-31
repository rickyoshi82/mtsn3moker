{{-- Terapkan tema sebelum halaman dirender agar tidak terjadi kilatan warna (FOUC). --}}
<script>
    (function () {
        try {
            var stored = localStorage.getItem('theme');
            var isDark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;

            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
        } catch (error) {
            // Abaikan bila localStorage tidak tersedia.
        }
    })();
</script>
