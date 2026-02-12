@php
    $fallbackHero = asset('assets/img/hero-default.webp');
    $heroBg = !empty($billboard?->image_url) ? asset('storage/' . $billboard->image_url) : $fallbackHero;
@endphp

<x-layout-guests :company="$company" page="home">
    <section class="hero-section d-flex align-items-center" id="heroSection"
        style="background-image: url('{{ $heroBg }}');">
        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
        <div class="container position-relative text-center text-white py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8" data-aos="fade-up" data-aos-duration="1000">
                    <h1 class="display-3 fw-bold mb-4">{{ $company->name }} - {{ $company->tagline }}</h1>
                    <p class="lead fs-4 mb-5 text-white-80" data-aos="fade-up" data-aos-delay="200"
                        style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                        {{ Str::limit(strip_tags($company->description), 200, '...') }}
                    </p>
                    <a href="#aboutSection" class="btn btn-hero-primary text-white fw-bold px-4 py-3 fs-5">Mulai
                        Sekarang</a>
                    {{-- <div class="d-flex gap-3 justify-content-center flex-wrap" data-aos="fade-up" data-aos-delay="400">
                        <button class="btn btn-hero-primary text-white fw-bold px-4 py-3 fs-5">Mulai Sekarang</button>
                        <button class="btn btn-hero-secondary text-white fw-bold px-4 py-3 fs-5">Pelajari Lebih
                            Lanjut</button>
                    </div> --}}
                </div>
            </div>
        </div>
        <div class="hero-fade-bottom"></div>
    </section>

    <!-- About Section -->
    <section class="py-5 bg-white about-section" id="aboutSection">
        <div class="container py-md-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                    <span class="section-label">Tentang Kami</span>
                    <h2 class="display-5 fw-black mt-3 mb-4">{{ $company->name }} untuk Produk Kusen Terbaik</h2>
                    <p class="fs-5 text-gray-custom mb-4">Kami adalah perusahaan konsultan yang berdedikasi untuk
                        memberikan solusi bisnis terbaik. Dengan pengalaman lebih dari satu dekade, kami telah membantu
                        ratusan klien mencapai target perusahaan dengan efisiensi tinggi dan inovasi terukur.</p>

                    <div class="d-flex gap-3 mb-4">
                        <div class="icon-box">
                            <span class="material-symbols-outlined fs-3">rocket_launch</span>
                        </div>
                        <div>
                            <h3 class="fs-5 fw-bold mb-2">Visi Kami</h3>
                            <p class="text-gray-custom mb-0">{{ strip_tags($company->visi) }}
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="icon-box">
                            <span class="material-symbols-outlined fs-3">handshake</span>
                        </div>
                        <div>
                            <h3 class="fs-5 fw-bold mb-2">Misi Kami</h3>
                            <p class="text-gray-custom mb-0 line-clamp-3">{{ strip_tags($company->misi) }}
                                klien.</p>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="text-primary-custom fw-bold text-decoration-none">
                        Baca Selengkapnya <span class="material-symbols-outlined align-middle">arrow_forward</span>
                    </a>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                    <div class="position-relative">
                        <div class="aspect-4-3 rounded-3 overflow-hidden shadow-lg"
                            style='background-image: url("{{ $heroBg }}"); background-size: cover; background-position: center;'>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="py-5" style="background-color: var(--background-light);">
        <div class="container py-md-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-label">Keunggulan</span>
                <h2 class="display-5 fw-black mt-3 mb-3">Kenapa Memilih Kami?</h2>
                <p class="fs-5 text-gray-custom mx-auto" style="max-width: 700px;">Kami menawarkan kombinasi keahlian,
                    dedikasi, dan nilai yang sulit ditandingi. Inilah yang membuat kami berbeda.</p>
            </div>

            <div class="row g-4">
                @foreach ($strenghts as $strenght)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="feature-card h-100">
                            <div class="feature-icon mb-4">
                                <i class="{{ $strenght->icon ?? 'fas fa-badge-check' }} fs-2"></i>
                            </div>
                            <h3 class="fs-4 fw-bold mb-3">{{ $strenght->title }}</h3>
                            <p class="text-gray-custom mb-0">{{ $strenght->description }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
    <!-- Testimonials & Partners Section -->
    <section class="py-5 bg-white">
        <div class="container py-md-5">
            <!-- Testimonials -->
            <div class="text-center mb-5" data-aos="fade-in">
                <h2 class="display-6 fw-black mb-3">Apa Kata Klien Kami</h2>
                <p class="text-gray-custom">Kepercayaan klien adalah prioritas utama kami.</p>
            </div>

            <div class="swiper reviewsSwiper mb-4">
                <div class="swiper-wrapper">
                    @foreach ($reviews as $review)
                        <div class="swiper-slide h-auto">
                            <div class="testimonial-card h-100">
                                <div class="star-rating d-flex gap-1 mb-3">
                                    <span class="material-symbols-outlined">star</span>
                                    <span class="material-symbols-outlined">star</span>
                                    <span class="material-symbols-outlined">star</span>
                                    <span class="material-symbols-outlined">star</span>
                                    <span class="material-symbols-outlined">star</span>
                                </div>
                                <p class="fst-italic mb-4">"{{ $review->message }}"</p>
                                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                    <div>
                                        <p class="fw-bold small mb-0">{{ $review->name }}</p>
                                        <p class="text-gray-custom small mb-0">{{ $review->subject }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="sw-dots type-circle d-flex justify-content-center reviews-pagination mt-4"></div>
            </div>

            <!-- Partners with Swiper -->
            <div class="pt-5 border-top" data-aos="fade-up">
                <p class="text-center text-muted small text-uppercase mb-4">Dipercaya oleh Perusahaan Terkemuka</p>
                <!-- Swiper -->
                <div class="swiper partnerSwiper">
                    <div class="swiper-wrapper align-items-center">
                        <!-- Partner 1 -->
                        @foreach ($clients as $item)
                            @php
                                $fallbackLogo = asset('assets/img/client-default.webp');
                                $logo = !empty($item->image_client)
                                    ? asset('storage/' . $item->image_client)
                                    : $fallbackLogo;
                            @endphp

                            <div class="swiper-slide d-flex justify-content-center">
                                <div
                                    class="d-flex align-items-center gap-2 fw-bold fs-5 text-secondary opacity-50 client-item">
                                    <img src="{{ $logo }}" alt="{{ $item->company_name }} logo"
                                        class="client-logo" loading="lazy" />
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Section -->
    <section class="py-5" style="background-color: var(--background-light);">
        <div class="container py-md-5">
            <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3" data-aos="fade-in">
                <div>
                    <h2 class="display-6 fw-black mb-2">Artikel Terbaru</h2>
                    <p class="text-gray-custom">Wawasan dan berita terkini seputar industri.</p>
                </div>
                <a href="#" class="btn btn-outline-secondary">Lihat Semua Artikel</a>
            </div>

            <div class="row g-4">
                @foreach ($articles as $article)
                    @php
                        $logo = asset('storage/' . $article->image_url);
                    @endphp
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                        <article class="blog-card shadow-sm h-100 p-3 rounded-3 bg-white">
                            <div class="blog-image-wrapper mb-3">
                                <div class="blog-image" style='background-image: url("{{ $logo }}");'>
                                </div>
                            </div>

                            <h3 class="fs-5 fw-bold my-2">{{ $article->title }}</h3>
                            <p class="text-gray-custom small line-clamp-3">
                                {{ Str::limit(strip_tags($article->description), 150, '...') }}
                            </p>
                            <div class="d-flex gap-2 text-muted small">
                                <span>{{ \Illuminate\Support\Carbon::parse($article->created_at)->translatedFormat('d F Y') }}</span>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @push('styles')
        <style>
            .client-logo {
                width: 100px;
                height: 100px;
                object-fit: contain;
                border-radius: 6px;
                flex: 0 0 auto;
            }

            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .reviewsSwiper .swiper-slide {
                height: auto;
            }
        </style>
    @endpush
</x-layout-guests>
