<!DOCTYPE html>
<html lang="en">
<head>
    <!-- SEO Meta Tags -->
    <title>Ardiya Shifwah Nugraha — Web Developer & Portfolio</title>
    <meta name="description" content="Portofolio resmi Ardiya Shifwah Nugraha, seorang Web Developer berpengalaman yang berspesialisasi dalam pengembangan web menggunakan PHP, Laravel, dan manajemen server mandiri (VPS).">
    <meta name="keywords" content="Ardiya Shifwah Nugraha, Sipa Nugraha, Web Developer Indonesia, Laravel Developer, PHP Developer, Portfolio Web, Ardiya Dev">
    <meta name="author" content="Ardiya Shifwah Nugraha">
    
    <!-- Open Graph / Media Sosial (Opsional agar tampil menarik saat dibagikan) -->
    <meta property="og:title" content="Ardiya Shifwah Nugraha — Web Developer & Portfolio">
    <meta property="og:description" content="Jelajahi portofolio proyek web, karya, dan keahlian pengembangan aplikasi menggunakan PHP dan Laravel di sini.">
    <meta property="og:type" content="website">

    <!-- Font Awesome & CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/portofolio.css') }}?v={{ time() }}">
    <!-- Kode link untuk logo/favicon di tab browser -->
    <link rel="icon" href="{{ asset('images/logo.png') }}">
</head>
<body>
    <header class="hero">
        <h1 class="judul1">Ardiya</h1>
        <button class="hamburger" id="hamburger" aria-label="Buka menu">
        <span></span>
        <span></span>
        <span></span>
        </button>
            <nav class="nav-bar" id="navBar">
                <a href="#">Home</a>
                <a href="#about-me">About</a>
                <a href="#portofolio">Portofolio</a>
                <a href="#service">Service</a>
                <a href="#achievement">Achievement</a>
                <a href="#contact">Contact</a>
            </nav>
                  <button class="theme-toggle" id="themeToggle" aria-label="Ganti Tema">
                    <i class="fa-solid fa-moon" id="themeIcon"></i>
                </button>
    </header>
    <section class="container-portofolio" id="portofolio">
                    <div class="header">
                        <h1 class="header-porto">- MY PROJECT -</h1>
                            <span class="deklarasi">
                            The following is a project that I have made
                            </span>
                    </div>
                    <div class="pemisah">
                        <div class="siganteng">

                            <img src="{{ asset('images/siganteng.png') }}" alt="" class="foto">
                            <div class="teks">
                                <h2>SiGanteng - UNIVERSITAS BHAMADA SLAWI</h2>
                                <p>
                                A system designed to facilitate academic processes at universities, 
                                featuring course registration (KRS), online examinations, and academic transcripts (KHS).
                                </p>
                            </div>
                        </div>
                        <div class="siganteng">

                            <img src="{{ asset('images/siganteng.png') }}" alt="" class="foto">
                            <div class="teks">
                                <h2>SiGanteng - UNIVERSITAS BHAMADA SLAWI</h2>
                                <p>
                                A system designed to facilitate academic processes at universities, 
                                featuring course registration (KRS), online examinations, and academic transcripts (KHS).
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
    <script>
           /*responsif*/
        const hamburger = document.getElementById('hamburger');
        const navBar = document.getElementById('navBar');
            hamburger.addEventListener('click', function () {
            hamburger.classList.toggle('active');
            navBar.classList.toggle('active');
            });
            // Tutup menu setelah link diklik
            document.querySelectorAll('.nav-bar a').forEach(link => {
            link.addEventListener('click', function () {
            hamburger.classList.remove('active');
            navBar.classList.remove('active');
            });
        });
        const themeToggle = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');
const htmlElement = document.documentElement;

// 1. Cek preferensi tema yang tersimpan saat halaman pertama kali dimuat
const savedTheme = localStorage.getItem('theme') || 'light';
if (savedTheme === 'dark') {
    htmlElement.setAttribute('data-theme', 'dark');
    if (themeIcon) {
        themeIcon.classList.replace('fa-moon', 'fa-sun');
    }
}

// 2. Event listener saat tombol toggle diklik dengan efek transisi dari kiri atas
themeToggle.addEventListener('click', function() {
    // Tambahkan kelas animasi ke body agar efek clip-path berjalan
    document.body.classList.add('animating-theme');

    const currentTheme = htmlElement.getAttribute('data-theme');
    
    // Ubah tema tepat di tengah-tengah animasi (misal: 300ms)
    setTimeout(() => {
        if (currentTheme === 'dark') {
            htmlElement.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
            if (themeIcon) {
                themeIcon.classList.replace('fa-sun', 'fa-moon');
            }
        } else {
            htmlElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            if (themeIcon) {
                themeIcon.classList.replace('fa-moon', 'fa-sun');
            }
        }
    }, 500);

    // Hapus kelas animasi setelah durasi animasi selesai (800ms)
    setTimeout(() => {
        document.body.classList.remove('animating-theme');
    }, 50);
});
    </script>
</body>
</html>