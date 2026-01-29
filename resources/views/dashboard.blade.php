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
        body {
            background: radial-gradient(circle at top, #020617, #000);
        }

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

        /* Custom Notification Toast */
        .notification-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #000;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.4);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
            z-index: 9999;
            font-weight: 600;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .notification-toast.hide {
            animation: slideOut 0.3s ease-out forwards;
        }

        .notification-toast i {
            font-size: 20px;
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
@include('nav.bar')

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



    <!-- <section class="py-8 px-6 bg-orange-800/70">
        <div class="max-w-6xl mx-auto text-center">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div data-aos="fade-up" class="bg-orange-900/60 p-6 rounded-xl border border-yellow-400/20 glow">
                    <p class="text-sm text-gray-400">Recharge Balance</p>
                    <h2 class="text-3xl font-bold text-yellow-400 mt-2">₦120,000</h2>
                </div>

                <div data-aos="fade-up" data-aos-delay="100" class="bg-orange-900/60 p-6 rounded-xl border border-yellow-400/20 glow">
                    <p class="text-sm text-gray-400">Investment Balance</p>
                    <h2 class="text-3xl font-bold text-yellow-400 mt-2">₦350,000</h2>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="bg-orange-900/60 p-6 rounded-xl border border-yellow-400/20 glow">
                    <p class="text-sm text-gray-400">Referral Balance</p>
                    <h2 class="text-3xl font-bold text-yellow-400 mt-2">₦45,000</h2>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="bg-orange-900/60 p-6 rounded-xl border border-yellow-400/20 glow">
                    <p class="text-sm text-gray-400">Commission Balance</p>
                    <h2 class="text-3xl font-bold text-yellow-400 mt-2">₦18,500</h2>
                </div>
            </div>
        </div>
    </section> -->

    <main class="max-w-7xl mx-auto px-6 py-3 pt-24 space-y-6">

        <!-- BALANCES -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="bg-black/80 p-3 rounded-xl grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-4">
            <div data-aos="zoom-in" class="bg-black/50 p-3 rounded-xl border border-yellow-400/30">
                <p class="text-sm text-gray-400">Invest Balance</p>
                <h2 class="text-2xl font-extrabold text-yellow-400 mt-2">₦{{ number_format(Auth::user()->balance) }}</h2>
            </div>

            <div data-aos="zoom-in" data-aos-delay="100" class="bg-black/50 p-3 rounded-xl border border-yellow-400/30">
                <p class="text-sm text-gray-400"> Referral Balance</p>
                <h2 class="text-2xl font-extrabold text-yellow-400 mt-2">₦{{ number_format(Auth::user()->referral, 0, '.', ',') }}</h2>
            </div>
            </div>
            <div class="bg-black/80 p-3 rounded-xl grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-4">
            <div data-aos="zoom-in" class="bg-black/50 p-3 rounded-xl border border-yellow-400/30">
                <p class="text-sm text-gray-400">Total Earnings</p>
                <h2 class="text-2xl font-extrabold text-yellow-400 mt-2">₦{{ number_format(Auth::user()->withdraw) }}</h2>
            </div>
    
            <div data-aos="zoom-in" data-aos-delay="100" class="bg-black/50 p-3 rounded-xl border border-yellow-400/30">
                <p class="text-sm text-gray-400">Recharge Balance</p>
                <h2 class="text-2xl font-extrabold text-yellow-400 mt-2">₦{{ number_format( Auth::user()->recharge) }}</h2>
            </div>
            </div>
        </section>

       
        <!-- PROFITS -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div data-aos="zoom-in" class="bg-black/50 p-6 rounded-xl border border-green-400/30">
                <p class="text-sm text-gray-400">Today's Invest Profit</p>
                <h2 class="text-4xl font-extrabold text-green-400 mt-2">₦{{ number_format($investProfit, 0, '.', ','),2 }}</h2>
            </div>

            <div data-aos="zoom-in" data-aos-delay="100" class="bg-black/50 p-6 rounded-xl border border-green-400/30">
                <p class="text-sm text-gray-400">Today's Referral Profit</p>
                <h2 class="text-4xl font-extrabold text-green-400 mt-2">₦{{ number_format($referralProfit, 0, '.', ','),2 }}</h2>
            </div>
        </section>

        <section class="py-6 px-6 bg-orange-900/60">
            <div class="max-w-6xl mx-auto text-center">



                <!-- IMAGE GRID -->
                <div class="flex justify-center ">

                    <!-- CAC IMAGE -->
                    <div style="height: 200px; opacity: 0.02;" data-aos="zoom-in" data-aos-delay="300" class="mx-4 text-center">
                        <img src="{{ asset('image/vest5.jpeg') }}"
                            class="rounded-xl glow hover:scale-105 transition duration-300"
                            alt="Vestora CAC Certificate">
                        <p class="mt-3 text-sm text-yellow-300 font-semibold">CAC Registration</p>
                    </div>



                </div>

            </div>
        </section>
        <!-- MINING SECTION -->
        <section data-aos="fade-up" class="bg-orange-900/60 p-6 rounded-xl border border-yellow-400/20">
            <h3 class="text-xl font-bold mb-4 text-yellow-400">Live Mining Operation</h3>

            <div class="grid md:grid-cols-3 gap-6 items-center">

                <!-- Mining Rig -->
                <div class="flex gap-4 justify-center">
                    <div class="w-16 h-16 bg-yellow-400/20 border border-yellow-400 mining-box rounded-lg"></div>
                    <div class="w-16 h-16 bg-yellow-400/20 border border-yellow-400 mining-box rounded-lg"></div>
                    <div class="w-16 h-16 bg-yellow-400/20 border border-yellow-400 mining-box rounded-lg"></div>
                </div>



                <section data-aos="zoom-in" class="bg-orange-900/80 p-8 rounded-xl border border-orange-400/20 glow">
                    <h3 class="text-xl font-bold mb-6 text-yellow-400 flex items-center gap-2">
                        <i class="bx bx-chip"></i> Mining Engine
                    </h3>
                    <br>
                    <br>

                    <div class="flex flex-col lg:flex-row items-center gap-10">

                        <!-- VISUAL MINING CORE -->
                        <div class="relative flex items-center justify-center">
                            <div class="orbit">
                                <div class="mining-node" style="top:-9px; left:50%"></div>
                                <div class="mining-node" style="bottom:-9px; left:50%"></div>
                                <div class="mining-node" style="left:-9px; top:50%"></div>
                                <div class="mining-node" style="right:-9px; top:50%"></div>
                            </div>
                            <div class="mining-core flex items-center justify-center text-black font-extrabold text-lg">
                                V
                            </div>
                        </div>

                        <!-- STATS -->
                        <div class="w-full space-y-4">
                            <div>
                                <p class="text-sm text-gray-400">Mining Status</p>
                                <p class="text-green-400 font-semibold">ACTIVE</p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-400">Hash Rate</p>
                                <p class="text-xl font-bold text-yellow-400">
                                    <span id="hashRate">0</span> H/s
                                </p>
                                <div class="energy-line mt-2"></div>
                            </div>

                            <div>
                                <p class="text-sm text-gray-400">Mining Earnings</p>
                                <p class="text-3xl font-extrabold text-green-400">
                                    ₦<span id="miningEarning">0</span>
                                </p>
                            </div>
                        </div>

                    </div>
                </section>


                <!-- Nodes -->
                <div class="text-center">
                    <p class="text-gray-400">Active Mining</p>
                    <h2 class="text-3xl font-bold text-yellow-400">{{ $firstActiveProduct ? $firstActiveProduct->name : 'No Active Plan' }}</h2>
                </div>

            </div>
        </section>

        <!-- EARNING GRAPH -->
        <section data-aos="fade-up" class="bg-orange-900/60 p-6 rounded-xl border border-yellow-400/20">
            <h3 class="text-lg font-semibold mb-4">Mining Earnings Overview</h3>
            <canvas id="earningChart" height="120"></canvas> 
            
        
        </section>

        <!-- REFERRAL -->
        <section data-aos="fade-up" class="bg-orange-900/60 p-6 rounded-xl border border-yellow-400/20">
            <h3 class="font-semibold mb-3">Referral Link</h3>
            <div class="flex gap-2">
                <input id="refLink" class="flex-1 bg-black border border-yellow-400/30 p-3 rounded-lg text-sm"
                    readonly value="{{ env('APP_URL') }}/register?id={{ Auth::user()->referral_id }}">
                <button onclick="copyRef()" class="bg-yellow-400 text-black px-5 rounded-lg font-semibold">
                    Copy
                </button>
            </div>
        </section>

        <!-- QUICK NAV -->
        <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <a href="/recharge" class="bg-black/50 p-4 rounded-xl border border-yellow-400/20 flex items-center gap-3 hover:bg-black/70 transition">
                <i class="bx bx-wallet text-yellow-400 text-2xl"></i> Recharge
            </a>
            <a href="/invest" class="bg-black/50 p-4 rounded-xl border border-yellow-400/20 flex items-center gap-3 hover:bg-black/70 transition">
                <i class="bx bx-line-chart text-yellow-400 text-2xl"></i> Invest
            </a>
           
        </section>

    </main>

    <!-- SCRIPTS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });

        function copyRef() {
            navigator.clipboard.writeText(document.getElementById("refLink").value);
            showNotification("Referral link copied!");
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'notification-toast';
            notification.innerHTML = `<i class="bx bx-check-circle"></i> ${message}`;
            document.body.appendChild(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('hide');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Fake mining hash animation
        setInterval(() => {
            document.getElementById("hash").innerText =
                Math.floor(1200 + Math.random() * 200);
        }, 1200);

        // Chart
        const chartData = @json($last7Days);
        new Chart(document.getElementById('earningChart'), {
            type: 'line',
            data: {
                labels: chartData.map(item => item.day),
                datasets: [{
                    data: chartData.map(item => item.earnings),
                    borderColor: '#eab308',
                    borderWidth: 2,
                    tension: .4,
                    fill: true,
                    backgroundColor: 'rgba(234, 179, 8, 0.1)'
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#9ca3af'
                        }
                    },
                    y: {
                        ticks: {
                            color: '#9ca3af',
                            callback: function(value) {
                                return '₦' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        let hash = 1200;

        setInterval(() => {
            hash += Math.floor(Math.random() * 20);
            document.getElementById("hashRate").innerText = hash.toLocaleString();
        }, 1200);

        // Time-based earnings calculation
        function calculateTimeBasedEarnings() {
            const now = new Date();
            const totalDailyEarnings = {{ $totalDailyEarnings }};

            // Calculate seconds since midnight
            const midnight = new Date(now);
            midnight.setHours(0, 0, 0, 0);
            const secondsSinceMidnight = (now - midnight) / 1000;

            // Total seconds in a day
            const totalSecondsInDay = 24 * 60 * 60;

            // Calculate percentage of day passed
            const dayProgress = secondsSinceMidnight / totalSecondsInDay;

            // Calculate current earnings based on time
            const currentEarnings = totalDailyEarnings * dayProgress;

            return currentEarnings;
        }

        // Animate counting to current earnings
        function animateEarnings() {
            const targetEarnings = calculateTimeBasedEarnings();
            const duration = 2000; // 2 seconds animation
            const startTime = Date.now();
            const startValue = 0;

            function updateEarnings() {
                const elapsed = Date.now() - startTime;
                const progress = Math.min(elapsed / duration, 1);

                // Easing function for smooth animation
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const currentValue = startValue + (targetEarnings - startValue) * easeOutQuart;

                document.getElementById("miningEarning").innerText = currentValue.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                if (progress < 1) {
                    requestAnimationFrame(updateEarnings);
                }
            }

            updateEarnings();
        }

        // Start animation when page loads
        animateEarnings();

        // Update earnings every minute to reflect time progression
        setInterval(animateEarnings, 60000);
    </script>

</body>

</html>