<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>VESTORA Mining Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .glow {
            box-shadow: 0 0 25px rgba(255, 165, 0, 0.45);
        }

        .mining-box {
            animation: pulse 2s infinite alternate;
        }

        @keyframes pulse {
            from {
                box-shadow: 0 0 10px #eab308;
            }

            to {
                box-shadow: 0 0 30px #eab308;
            }
        }

        .hash {
            animation: count 1.5s infinite linear;
        }

        /* Mining animation */
        .mining-core {
            position: relative;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, #facc15, #ca8a04);
            box-shadow: 0 0 40px rgba(250, 204, 21, 0.8);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.08);
            }

            100% {
                transform: scale(1);
            }
        }

        .mining-node {
            position: absolute;
            width: 18px;
            height: 18px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 12px #22c55e;
        }

        .orbit {
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            animation: spin 10s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .energy-line {
            height: 4px;
            width: 0;
            background: linear-gradient(90deg, transparent, #facc15, transparent);
            animation: energy 1.2s infinite;
        }

        @keyframes energy {
            from {
                width: 0;
            }

            to {
                width: 100%;
            }
        }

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

<body class="bg-gradient-to-br from-orange-900 via-orange-700 to-yellow-600 text-white overflow-x-hidden">

    <!-- HEADER -->
    <header class="fixed top-0 w-full bg-black/80 backdrop-blur-md z-50">
        <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
           <div class="flex items-center">
                <img src="{{ asset('image/logo.png') }}" alt="Vestora Logo" class="h-8 w-8 mr-3 rounded">
                <span class="text-3xl font-bold text-yellow-300">VESTORA</span>
            </div>
            <div class="font-semibold">
                User: <span class="text-yellow-400">{{ Auth::user()->username }}</span>
            </div>
        </div>
    </header>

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

    @include('nav.alart')
    <!-- ================= INVESTMENT PACKAGES ================= -->
    <section class="py-20 px-6 bg-black/20">
        <h2 class="text-4xl font-bold text-center glow-text mb-14" data-aos="fade-up">
            Investment Packages
        </h2>

        @php
        $packages = App\Models\Product::where('status', 'active')->get();
        @endphp
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8">
            @foreach ($packages as $package)
            @php
                $isPurchased = App\Models\Active_product::where('user_id', auth()->id())->where('product_id', $package->id)->exists();
            @endphp
            <div class="card-bg glow p-3 rounded-xl">
                <div class=" flex items-center" data-aos="zoom-in">
                    <div class="flex-1">
                        <img src="{{ asset('images/' . $package->image ?? 'image/vest1.jpeg') }}" alt="Starter Plan" class="w-full h-32 object-cover rounded-lg">
                    </div>
                    <div class="flex-1 pl-3 text-left">
                        <h3 class="text-2xl font-bold mb-4">{{ $package->name }}</h3>
                        <p class="text-yellow-300 text-xl mb-4 border-b border-yellow-400/30">₦{{ number_format($package->price, 2) }}</p>
                        <p class="border-b border-yellow-400/30">Daily Return: {{ number_format($package->daily) }}</p>
                        <p class="border-b border-yellow-400/30">Duration: {{ $package->duration }} Days</p>
                        <p class="border-b border-yellow-400/30">Total Return: {{ number_format($package->daily * $package->duration ) }}</p>
                        <p class="border-b border-yellow-400/30"> Commission: {{ $package->commission }}%</p>
                        @if($isPurchased)
                            <p class="text-green-400 font-semibold mt-2">Already Purchased</p>
                        @endif
                    </div>

                </div>
                @if(!$isPurchased)
                <form action="{{ route('activate.plan', $package->id) }}" method="post">
                    @csrf
                    <button class="mt-4 w-full bg-yellow-400 text-black px-6 py-2 rounded-lg font-semibold hover:bg-yellow-500 transition">Activate Plan</button>
                </form>
                @else
                <button class="mt-4 w-full bg-green-400 text-black px-6 py-2 rounded-lg font-semibold cursor-not-allowed" disabled>Activated</button>
                @endif
            </div>

            @endforeach

        </div>
    </section>




    <!-- SCRIPTS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });

        
    </script>

    @include('nav.bar')

</body>

</html>