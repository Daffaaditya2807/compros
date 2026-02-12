@props(['company'])
<header class="header-navbar navbar-transparent sticky-top" id="mainNavbar">
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container-fluid px-4 px-md-5">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}"
                    class="navbar-brand-icon" />
                <span class="fw-bold fs-5">{{ $company->name }}</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="material-symbols-outlined">menu</span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-3">
                    <li class="nav-item"><a class="nav-link active" href="index.html">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="about-company.html">Tentang Kami</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="layanan.html" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Layanan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="layanan.html">Semua Layanan</a></li>
                            <li><a class="dropdown-item" href="detail-layanan.html">Konsultasi Strategis</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="portfolio.html">Portofolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.html">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.html">Blog</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
