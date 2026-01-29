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

    <!-- ================= DEPOSIT AND WITHDRAW HISTORY ================= -->
    <section class="py-20 px-6 bg-black/20">
        <h2 class="text-2xl font-bold text-center glow-text mb-14" data-aos="fade-up">
            Transaction History
        </h2>

        <div class="max-w-4xl mx-auto">
            @forelse($histories as $history)
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-xl p-6 mb-6 shadow-xl border border-gray-700 hover:border-orange-500 transition duration-300" data-aos="fade-up">

                <!-- Header Row -->
                <div class="flex justify-between items-start mb-4 pb-4 border-b border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-2 justify-between w-full">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                @if($history->type === 'deposit')
                                <div class="bg-green-500/20 p-2 rounded-lg">
                                    <i class='bx bx-down-arrow-circle text-green-400 text-2xl'></i>
                                </div>
                                <h3 class="text-xl font-bold text-green-400">Deposit</h3>
                                @elseif($history->type === 'referral')
                                <div class="bg-green-500/20 p-2 rounded-lg">
                                    <i class='bx bx-down-arrow-circle text-green-400 text-2xl'></i>
                                </div>
                                <h3 class="text-xl font-bold text-green-400">Referral</h3>
                                @else
                                <div class="bg-red-500/20 p-2 rounded-lg">
                                    <i class='bx bx-up-arrow-circle text-red-400 text-2xl'></i>
                                </div>
                                <h3 class="text-xl font-bold text-red-400">Withdrawal</h3>
                                @endif
                            </div>
                            <p class="text-gray-400 text-sm">{{ $history->created_at->format('M d, Y H:i A') }}</p>
                        </div>
                        <div class="text-right">
                            <h2 class="text-3xl font-bold text-yellow-300">
                                @if($history->type === 'deposit' || $history->type === 'referral')
                                +
                                @else
                                -
                                @endif
                                ₦{{ number_format($history->amount, 2) }}
                            </h2>
                            <p class="text-gray-400 text-sm mt-1">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                    @if($history->status === 'completed')
                                        bg-green-500/20 text-green-300
                                    @elseif($history->status === 'pending')
                                        bg-yellow-500/20 text-yellow-300
                                    @else
                                        bg-red-500/20 text-red-300
                                    @endif
                                ">
                                    {{ ucfirst($history->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-700/30 p-4 rounded-lg border border-gray-700/50">
                        <p class="text-gray-400 text-sm mb-1">Transaction ID</p>
                        <p class="text-white font-semibold">{{ $history->transaction_id }}</p>
                    </div>

                    <div class="bg-gray-700/30 p-4 rounded-lg border border-gray-700/50">
                        <p class="text-gray-400 text-sm mb-1">Payment Method</p>
                        <p class="text-white font-semibold capitalize">{{ $history->payment_method ?? 'N/A' }}</p>
                    </div>

                    @if($history->type === 'deposit' && $history->bank_name)
                    <div class="bg-gray-700/30 p-4 rounded-lg border border-gray-700/50">
                        <p class="text-gray-400 text-sm mb-1">Bank Name</p>
                        <p class="text-white font-semibold">{{ $history->bank_name }}</p>
                    </div>

                    <div class="bg-gray-700/30 p-4 rounded-lg border border-gray-700/50">
                        <p class="text-gray-400 text-sm mb-1">Account Name</p>
                        <p class="text-white font-semibold">{{ $history->account_name }}</p>
                    </div>
                    @else
                    <div class="bg-gray-700/30 p-4 rounded-lg border border-gray-700/50 md:col-span-2">
                        <p class="text-gray-400 text-sm mb-1">Description</p>
                        <p class="text-white font-semibold">{{ $history->description ?? 'Transaction completed successfully' }}</p>
                    </div>
                    @endif
                </div>

            </div>
            @empty
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-xl p-12 shadow-xl border border-gray-700 text-center">
                <i class='bx bx-inbox text-6xl text-gray-600 mb-4'></i>
                <h3 class="text-2xl font-bold text-gray-300 mb-2">No Transactions Yet</h3>
                <p class="text-gray-400">Your transaction history will appear here once you make your first deposit or withdrawal.</p>
            </div>
            @endforelse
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