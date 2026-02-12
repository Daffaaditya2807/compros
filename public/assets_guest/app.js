document.addEventListener("DOMContentLoaded", function () {
    initAos();
    initFilterButtons(".btn-filter");
    initFilterButtons(".btn-filter-blog");

    const page = document.body.dataset.page;

    if (page === "home") {
        initHomePage();
    }

    if (page === "about-company") {
        initAboutCompanyPage();
    }

    if (page === "contact") {
        initContactForm();
    }
});

function initAos() {
    if (!window.AOS || typeof window.AOS.init !== "function") {
        return;
    }

    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
}

function initFilterButtons(selector) {
    const buttons = document.querySelectorAll(selector);
    if (!buttons.length) {
        return;
    }

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            buttons.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");
        });
    });
}

function initHomePage() {
    if (window.Swiper && document.querySelector(".partnerSwiper")) {
        new Swiper(".partnerSwiper", {
            slidesPerView: 2,
            spaceBetween: 30,
            loop: true,
            grabCursor: true,
            speed: 5000,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
            },
            breakpoints: {
                576: {
                    slidesPerView: 3,
                },
                768: {
                    slidesPerView: 4,
                },
                992: {
                    slidesPerView: 5,
                },
                1200: {
                    slidesPerView: 6,
                },
            },
        });
    }

    if (window.Swiper && document.querySelector(".reviewsSwiper")) {
        new Swiper(".reviewsSwiper", {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            grabCursor: true,
            pagination: {
                el: ".reviews-pagination",
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                992: {
                    slidesPerView: 3,
                },
            },
        });
    }

    const navbar = document.getElementById("mainNavbar");
    const heroSection = document.getElementById("heroSection");
    if (!navbar || !heroSection) {
        return;
    }

    function checkScroll() {
        if (window.scrollY < heroSection.offsetHeight - 76) {
            navbar.classList.add("navbar-transparent");
            navbar.classList.remove("bg-white", "shadow-sm");
        } else {
            navbar.classList.remove("navbar-transparent");
            navbar.classList.add("bg-white", "shadow-sm");
        }
    }

    window.addEventListener("scroll", checkScroll);
    checkScroll();
}

function initAboutCompanyPage() {
    if (window.GLightbox) {
        GLightbox({
            touchNavigation: true,
            loop: true,
            autoplayVideos: true
        });
    }

    if (window.Swiper && document.querySelector(".partnerSwiper")) {
        new Swiper(".partnerSwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            grabCursor: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                576: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
                992: {
                    slidesPerView: 4,
                    spaceBetween: 30,
                },
            },
        });
    }
}

function initContactForm() {
    const form = document.getElementById("contactForm");
    if (!form) {
        return;
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        if (form.checkValidity()) {
            alert("Terima kasih! Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.");
            form.reset();
            form.classList.remove("was-validated");
        } else {
            form.classList.add("was-validated");
        }
    });
}
