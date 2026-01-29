<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Vestora – Smart Digital Investments</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

    <style>
        /* Glow theme */
        .glow {
            box-shadow: 0 0 25px rgba(255, 165, 0, 0.45);
        }

        .card-glow:hover {
            box-shadow: 0 0 35px rgba(255, 180, 0, 0.7);
            transform: translateY(-6px);
        }

        /* Floating particles */
        .particle {
            position: absolute;
            background: hsla(43, 100%, 50%, 0.70);
            border-radius: 50%;
            animation: float 12s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }

            50% {
                opacity: 1;
            }

            100% {
                transform: translateY(-120vh) translateX(40px);
                opacity: 0;
            }
        }
    </style>
</head>

@if (Auth::check())

@include('nav.bar')
@endif
<body class="bg-gradient-to-br from-orange-900 via-orange-700 to-yellow-600 text-white overflow-x-hidden">

    <!-- NAVIGATION BAR -->
    <nav class="fixed top-0 w-full bg-black/80 backdrop-blur-md z-50">
        <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            <div class="flex items-center">
                <img src="{{ asset('image/logo.png') }}" alt="Vestora Logo" class="h-12 w-12 mr-3 rounded">
                <span class="text-3xl font-bold text-yellow-300">Vestora</span>
            </div>
            <a href="/dashboard" class="text-white hover:text-yellow-300 transition">
                <i class="bx bx-dashboard-alt text-3xl"></i>
            </a>
        </div>
    </nav>

    <!-- PARTICLES -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <script>
            for (let i = 0; i < 40; i++) {
                document.write(`<span class="particle" style="
                width:${Math.random()*6+4}px;
                height:${Math.random()*6+4}px;
                left:${Math.random()*100}%;
                bottom:-10%;
                animation-duration:${Math.random()*10+6}s;
            "></span>`);
            }
        </script>
    </div>
<section class="relative overflow-hidden bg-gradient-to-br from-black via-gray-900 to-black text-white">
    <div class="max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center">

        <!-- Text -->
        <div data-aos="fade-right">
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                Grow Your Wealth <br>
                <span class="text-yellow-300">Intelligently & Securely</span>
            </h1>

            <p class="mt-6 text-gray-300 text-lg">
                Vestora is a next-generation digital investment platform designed to help you
                earn consistent daily income through smart asset allocation and expert trading.
            </p>

            <div class="mt-8 flex gap-4">
                @if (Auth::check())
                <a href="/dashboard" 
                   class="px-6 py-3  bg-orange-500/60 hover:bg-red-700 rounded-xl font-semibold shadow-lg transition">
                    Get Started
                </a>
                @else
                 <a href="/register" 
                   class="px-6 py-3  bg-orange-500/60 hover:bg-red-700 rounded-xl font-semibold shadow-lg transition">
                    Get Started
                </a>
                @endif
                <a href="#about"
                   class="px-6 py-3 border border-gray-600 rounded-xl hover:bg-white/10 transition">
                    Learn More
                </a>
            </div>
        </div>

        <!-- Image -->
        <div data-aos="zoom-in">
            <img src="/image/vest3.jpeg" alt="AI Investment"
                 class="w-full rounded-xl drop-shadow-[0_0_40px_rgba(239,68,68,0.4)]">
        </div>

    </div>
</section>

    <!-- HERO -->
    <section class="py-6 px-6 bg-orange-900/60">
        <div class="max-w-6xl mx-auto text-center">

            <h2 class="text-4xl font-bold text-yellow-300 mb-6" data-aos="fade-up">
                Who Are We (VESTORA)?
            </h2>

            <p class="max-w-3xl mx-auto text-orange-100 mb-14" data-aos="fade-up" data-aos-delay="150">
                Vestora connects users to profitable digital investment opportunities using
        transparency, technology, and expert asset management..
            </p>

            <!-- IMAGE GRID -->
            <div class="flex justify-center ">

                <!-- CAC IMAGE -->
                <div style="height: 200px; opacity: 0.1;" data-aos="zoom-in" data-aos-delay="300" class="mx-4 text-center">
                    <img src="{{ asset('image/vest5.jpeg') }}"
                        class="rounded-xl glow hover:scale-105 transition duration-300"
                        alt="Vestora CAC Certificate">
                    <p class="mt-3 text-sm text-yellow-300 font-semibold">CAC Registration</p>
                </div>



            </div>

        </div>
    </section>

    

    <!-- HOW FUNDS WORK -->
    <section class="py-24 bg-gray-100 text-black">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-8">
            <div data-aos="fade-up" class="bg-white p-6 rounded-xl shadow">
                <i class="bx bx-wallet text-4xl text-red-500"></i>
                <h3 class="font-bold mt-3">Investment Pool</h3>
                <p class="text-gray-600">Funds are pooled for diversification.</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="100" class="bg-white p-6 rounded-xl shadow">
                <i class="bx bx-layer text-4xl text-red-500"></i>
                <h3 class="font-bold mt-3">Risk Control</h3>
                <p class="text-gray-600">Multiple sectors reduce exposure.</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="200" class="bg-white p-6 rounded-xl shadow">
                <i class="bx bx-line-chart text-4xl text-red-500"></i>
                <h3 class="font-bold mt-3">Expert Trading</h3>
                <p class="text-gray-600">Professionals manage assets.</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="300" class="bg-white p-6 rounded-xl shadow">
                <i class="bx bx-money text-4xl text-red-500"></i>
                <h3 class="font-bold mt-3">Daily Profits</h3>
                <p class="text-gray-600">Consistent earning cycles.</p>
            </div>
        </div>
    </section>

    <section class="py-24 bg-black">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <img src="{{ asset('image/vest2.jpeg') }}" data-aos="fade-right" class="rounded-xl">
            <div data-aos="fade-left">
                <h2 class="text-4xl font-extrabold mb-6">Why Investors Trust Vestora</h2>
                <ul class="space-y-4 text-gray-300">
                    <li>✔ AI-driven strategies</li>
                    <li>✔ Daily income plans</li>
                    <li>✔ Secure withdrawals</li>
                    <li>✔ Affiliate rewards</li>
                    <li>✔ Scalable infrastructure</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- HOW WE PAY USERS (FROM IMAGE) -->
    <section class="py-24 px-6 bg-orange-800/70">
        <div class="max-w-6xl mx-auto text-center">

            <h2 class="text-4xl font-bold text-yellow-300 mb-8">
                HOW WE PAY OUR USERS
            </h2>

            <p class="max-w-3xl mx-auto mb-16 text-orange-100">
                VESTORA partners with top forex traders, financial institutions, and business
                tycoons across Africa with strong experience in diversified asset management.
            </p>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <div data-aos="fade-up" class="bg-orange-900/80 p-6 rounded-xl card-glow transition">
                    <i class="bx bx-line-chart text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="font-bold text-xl mb-2">Forex & Currency Trading</h3>
                    <p class="text-sm text-orange-100">
                        Professional forex trading strategies generating daily profits.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="100" class="bg-orange-900/80 p-6 rounded-xl card-glow transition">
                    <i class="bx bx-world text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="font-bold text-xl mb-2">Import & Export</h3>
                    <p class="text-sm text-orange-100">
                        Cross-border trade of high-value commodities.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="bg-orange-900/80 p-6 rounded-xl card-glow transition">
                    <i class="bx bx-buildings text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="font-bold text-xl mb-2">Real Estate</h3>
                    <p class="text-sm text-orange-100">
                        Property development and asset appreciation.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="bg-orange-900/80 p-6 rounded-xl card-glow transition">
                    <i class="bx bx-leaf text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="font-bold text-xl mb-2">Commodity Trading</h3>
                    <p class="text-sm text-orange-100">
                        Agriculture, oil, metals & natural resources.
                    </p>
                </div>

                <div data-aos="fade-up" data-aos-delay="400" class="bg-orange-900/80 p-6 rounded-xl card-glow transition">
                    <i class="bx bx-chip text-4xl text-yellow-300 mb-4"></i>
                    <h3 class="font-bold text-xl mb-2">Tech Startups</h3>
                    <p class="text-sm text-orange-100">
                        High-growth digital businesses and innovations.
                    </p>
                </div>

            </div>

            <p class="max-w-4xl mx-auto mt-16 text-orange-100">
                Through these partnerships, Vestora pools investors’ funds and allocates them into
                high-performing ventures managed by professionals with proven track records.
            </p>

        </div>
    </section>

    <!-- TESTIMONIALS (15 SLIDES) -->
    <section class="py-24 px-6">
        <div class="max-w-5xl mx-auto text-center">

            <h2 class="text-4xl font-bold text-yellow-300 mb-12">
                What Our Investors Say
            </h2>

            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    <script>
                        const testimonials = [
                            "Vestora changed my financial life.",
                            "Daily earnings are consistent.",
                            "Transparent and reliable platform.",
                            "Best investment decision I made.",
                            "Withdrawals are fast and smooth.",
                            "Professional management team.",
                            "My capital grows daily.",
                            "Highly recommended platform.",
                            "Perfect for long-term growth.",
                            "Easy to use dashboard.",
                            "Support team is responsive.",
                            "Clear investment structure.",
                            "Trustworthy and secure.",
                            "Smart diversification strategy.",
                            "Results speak for themselves."
                        ];

                        testimonials.forEach(t => {
                            document.write(`
<div class="swiper-slide">
<div class="bg-orange-900/80 p-8 rounded-xl glow">
<p class="text-orange-100 italic mb-4">"${t}"</p>
<h4 class="font-bold text-yellow-300">Verified Investor</h4>
</div>
</div>
`);
                        });
                    </script>

                </div>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-black py-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-gray-400 mb-4">&copy; 2026 Vestora. All rights reserved.</p>
            <div class="flex justify-center space-x-6">
                <a href="#" class="text-gray-400 hover:text-yellow-300 transition"><i class="bx bxl-facebook text-2xl"></i></a>
                <a href="#" class="text-gray-400 hover:text-yellow-300 transition"><i class="bx bxl-twitter text-2xl"></i></a>
                <a href="#" class="text-gray-400 hover:text-yellow-300 transition"><i class="bx bxl-instagram text-2xl"></i></a>
                <a href="#" class="text-gray-400 hover:text-yellow-300 transition"><i class="bx bxl-linkedin text-2xl"></i></a>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic'
        });

       
    </script>
    <script>
        new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 3500
            },
            slidesPerView: 1,
            breakpoints: {
                768: {
                    slidesPerView: 2
                }
            }
        });
    </script>

</body>

</html>