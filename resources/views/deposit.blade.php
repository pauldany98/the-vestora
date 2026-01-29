<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>VESTORA Deposit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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

        /* SweetAlert Custom Styling */
        .swal2-popup {
            background: linear-gradient(135deg, rgba(124, 45, 18, 0.95) 0%, rgba(180, 83, 9, 0.95) 100%);
            box-shadow: 0 0 40px rgba(249, 115, 22, 0.6), 0 0 80px rgba(251, 146, 60, 0.3);
            border: 2px solid rgba(251, 146, 60, 0.5);
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        .swal2-title {
            color: #fbbf24;
            font-weight: 700;
            text-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        }

        .swal2-html-container {
            color: #fef3c7;
        }

        .swal2-confirm {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.5);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .swal2-confirm:hover {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
            box-shadow: 0 0 30px rgba(249, 115, 22, 0.8);
        }

        .swal2-icon {
            border-color: #f97316;
        }

        .swal2-icon.swal2-warning {
            color: #fbbf24;
        }

        .swal2-icon.swal2-success {
            color: #22c55e;
        }

        .swal2-icon.swal2-error {
            color: #ef4444;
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

    <!-- ================= DEPOSIT ================= -->
    <section class="py-20 px-6 bg-black/20">
        <h2 class="text-4xl font-bold text-center glow-text mb-14" data-aos="fade-up">
            Deposit Funds
        </h2>

        <div class="max-w-4xl mx-auto bg-gradient-to-br from-gray-900 to-gray-800 p-8 rounded-xl shadow-2xl border border-gray-700">
            <form action="{{ route('deposit.post') }}" method="post" id="depositForm">
                @csrf
                <div class="mb-6">
                    <label for="amount" class="block text-xl font-semibold mb-2 text-gray-200">User Email</label>
                    <input type="text" id="amount" name="email" readonly value="{{ Auth::user()->email }}" step="0.01" min="100" required class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white placeholder-gray-400 transition duration-200">
                </div>
                <div class="mb-6">
                    <label for="payment_method" class="block text-xl font-semibold mb-2 text-gray-200">Payment Method</label>
                    <select id="payment_method" name="payment_method" required class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white transition duration-200">
                        <option value="">Select Payment Method</option>
                        <option value="bank_transfer"><i class='bx bxs-bank text-4xl'></i> Bank Transfer</option>
                        <option value="paypal"> <i class='bx bx-credit-card text-4xl'></i> Pay Online</option>
                        <option value="crypto"> <i class='bx bxl-bitcoin text-4xl'></i> Cryptocurrency</option>
                    </select>
                </div>

                <!-- Bank Transfer Fields -->
                <div id="bankTransferFields" class="hidden mb-6 space-y-4">
                   <div class="p-6 rounded-lg bg-gradient-to-br from-green-900/30 to-blue-900/30 border-2 border-green-500/50">
                        <h3 class="text-lg font-bold text-green-400 mb-4 flex items-center gap-2">
                            <i class='bx bxs-bank text-2xl'></i>
                            Bank Transfer Details
                        </h3>
                        
                        <!-- Account Number -->
                        <div class="mb-4 p-3 bg-black/40 rounded-lg border border-green-500/30">
                            <p class="text-gray-400 text-sm mb-1">Account Number</p>
                            <div class="flex items-center justify-between">
                                <p class="text-xl font-bold text-green-400">0427429211</p>
                                <button type="button" onclick="copyToClipboard('0427429211', 'Account Number copied!')" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-semibold transition flex items-center gap-2">
                                    <i class='bx bx-copy text-lg'></i>
                                    Copy
                                </button>
                            </div>
                        </div>

                        <!-- Bank Name -->
                        <div class="mb-4 p-3 bg-black/40 rounded-lg border border-green-500/30">
                            <p class="text-gray-400 text-sm mb-1">Bank Name</p>
                            <p class="text-xl font-bold text-blue-400">WEMA BANK</p>
                        </div>

                        <!-- Account Name -->
                        <div class="mb-4 p-3 bg-black/40 rounded-lg border border-green-500/30">
                            <p class="text-gray-400 text-sm mb-1">Account Name</p>
                            <div class="flex items-center justify-between">
                                <p class="text-lg font-bold text-yellow-400">MESHACK SHEKWOMWAZA BALA</p>
                               
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="mt-4 p-3 bg-orange-900/30 border border-orange-500/50 rounded-lg">
                            <p class="text-orange-300 text-sm flex items-start gap-2">
                                <i class='bx bx-info-circle text-lg mt-0.5'></i>
                                <span>Transfer the amount to the bank account above, then fill in the details below to confirm your deposit.</span>
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="amount" class="block text-xl font-semibold mb-2 text-gray-200">Amount Sent</label>
                        <input type="number" id="amount" name="amount" class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white placeholder-gray-400 transition duration-200">
                    </div>
                    <div>
                        <label for="bank_name" class="block text-xl font-semibold mb-2 text-gray-200">Bank Name</label>
                        <input type="text" id="bank_name" name="bank_name" class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white placeholder-gray-400 transition duration-200">
                    </div>
                    <div>
                        <label for="account_name" class="block text-xl font-semibold mb-2 text-gray-200">Account Name</label>
                        <input type="text" id="account_name" name="account_name" class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white placeholder-gray-400 transition duration-200">
                    </div>
                </div>

                <!-- Payment Method Message -->
                <div id="paymentMessage" class="hidden mb-6 p-4 rounded-lg border-2 border-red-500 bg-red-900/20">
                    <div class="flex items-center space-x-3">
                        <i class="bx bx-error text-red-400 text-2xl"></i>
                        <div>
                            <h3 class="text-lg font-semibold text-red-400">Payment Method Unavailable</h3>
                            <p class="text-red-300">This payment method is not available at the moment. Please choose Bank Transfer.</p>
                        </div>
                    </div>
                </div>
                <button type="submit" id="submitBtn" class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 text-black px-6 py-4 rounded-lg font-bold text-lg hover:from-yellow-600 hover:to-yellow-700 transform hover:scale-105 transition duration-200 shadow-lg">Deposit Now</button>
            </form>
        </div>

    </section>

    <!-- MONIFY CHECKOUT MODAL -->
    <div id="monifyModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl shadow-2xl border border-gray-700 w-full max-w-md mx-4 relative">
            <!-- Close Button -->
            <button onclick="closeMonifyModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                <i class='bx bx-x text-2xl'></i>
            </button>

            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 rounded-t-2xl">
                <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                    <i class='bx bx-wallet text-3xl'></i>
                    Pay Online with Monify
                </h2>
                <p class="text-blue-100 mt-2">Fast and secure payment processing</p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="mb-6 p-4 rounded-lg bg-yellow-900/30 border-2 border-yellow-500">
                    <div class="flex items-start gap-3">
                        <i class='bx bx-info-circle text-yellow-400 text-2xl mt-1'></i>
                        <div>
                            <h3 class="font-bold text-yellow-300 mb-1">Coming Soon</h3>
                            <p class="text-yellow-200 text-sm">This payment method is not available at the moment. We're integrating Monify for smooth online payments. Please use Bank Transfer for now.</p>
                        </div>
                    </div>
                </div>

                <!-- Demo Info -->
                <div class="space-y-4">
                    <div class="p-4 bg-gray-700/50 rounded-lg border border-gray-600">
                        <p class="text-gray-300 text-sm mb-2">What's coming:</p>
                        <ul class="text-gray-300 text-sm space-y-1">
                            <li class="flex items-center gap-2">
                                <i class='bx bx-check text-green-400'></i>
                                Multiple card payment options
                            </li>
                            <li class="flex items-center gap-2">
                                <i class='bx bx-check text-green-400'></i>
                                Instant payment confirmation
                            </li>
                            <li class="flex items-center gap-2">
                                <i class='bx bx-check text-green-400'></i>
                                Secure encryption
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Button -->
                <button onclick="closeMonifyModal()" class="w-full mt-6 bg-gradient-to-r from-gray-700 to-gray-600 text-white px-6 py-3 rounded-lg font-bold hover:from-gray-600 hover:to-gray-500 transition duration-200">
                    Go Back
                </button>
            </div>
        </div>
    </div>

    <!-- CRYPTO CHECKOUT MODAL -->
    <div id="cryptoModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl shadow-2xl border border-gray-700 w-full max-w-md mx-4 relative">
            <!-- Close Button -->
            <button onclick="closeCryptoModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                <i class='bx bx-x text-2xl'></i>
            </button>

            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-600 to-yellow-600 p-6 rounded-t-2xl">
                <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                    <i class='bx bxl-bitcoin text-3xl'></i>
                    Cryptocurrency Payment
                </h2>
                <p class="text-orange-100 mt-2">Decentralized blockchain transactions</p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="mb-6 p-4 rounded-lg bg-red-900/30 border-2 border-red-500">
                    <div class="flex items-start gap-3">
                        <i class='bx bx-info-circle text-red-400 text-2xl mt-1'></i>
                        <div>
                            <h3 class="font-bold text-red-300 mb-1">Not Available Yet</h3>
                            <p class="text-red-200 text-sm">Cryptocurrency payments are currently disabled. Our blockchain integration is under development. Please use Bank Transfer for now.</p>
                        </div>
                    </div>
                </div>

                <!-- Supported Coins -->
                <div class="space-y-4">
                    <p class="text-gray-300 text-sm font-semibold">Supported coins (coming soon):</p>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3 bg-gray-700/50 rounded-lg border border-gray-600 text-center">
                            <i class='bx bxl-bitcoin text-yellow-400 text-3xl'></i>
                            <p class="text-gray-300 text-xs mt-2">Bitcoin</p>
                        </div>
                        <div class="p-3 bg-gray-700/50 rounded-lg border border-gray-600 text-center">
                            <i class='bx bxl-ethereum text-purple-400 text-3xl'></i>
                            <p class="text-gray-300 text-xs mt-2">Ethereum</p>
                        </div>
                        <div class="p-3 bg-gray-700/50 rounded-lg border border-gray-600 text-center">
                            <i class='bx bxl-ethereum text-blue-400 text-3xl'></i>
                            <p class="text-gray-300 text-xs mt-2">USDT</p>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="mt-6 p-4 bg-gray-700/50 rounded-lg border border-gray-600">
                    <p class="text-gray-300 text-sm mb-3">Future features:</p>
                    <ul class="text-gray-300 text-sm space-y-1">
                        <li class="flex items-center gap-2">
                            <i class='bx bx-check text-green-400'></i>
                            Live price conversion
                        </li>
                        <li class="flex items-center gap-2">
                            <i class='bx bx-check text-green-400'></i>
                            Wallet integration
                        </li>
                        <li class="flex items-center gap-2">
                            <i class='bx bx-check text-green-400'></i>
                            Transaction tracking
                        </li>
                    </ul>
                </div>

                <!-- Button -->
                <button onclick="closeCryptoModal()" class="w-full mt-6 bg-gradient-to-r from-gray-700 to-gray-600 text-white px-6 py-3 rounded-lg font-bold hover:from-gray-600 hover:to-gray-500 transition duration-200">
                    Go Back
                </button>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });

        // Payment method change handler
        document.getElementById('payment_method').addEventListener('change', function() {
            const bankTransferFields = document.getElementById('bankTransferFields');
            const paymentMessage = document.getElementById('paymentMessage');
            const submitBtn = document.getElementById('submitBtn');
            const bankNameInput = document.getElementById('bank_name');
            const accountNameInput = document.getElementById('account_name');

            if (this.value === 'bank_transfer') {
                // Show bank transfer fields
                bankTransferFields.classList.remove('hidden');
                bankNameInput.required = true;
                accountNameInput.required = true;

                // Hide message and enable submit
                paymentMessage.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else if (this.value === 'paypal') {
                // Show Monify modal
                bankTransferFields.classList.add('hidden');
                bankNameInput.required = false;
                accountNameInput.required = false;
                paymentMessage.classList.add('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                openMonifyModal();
            } else if (this.value === 'crypto') {
                // Show Crypto modal
                bankTransferFields.classList.add('hidden');
                bankNameInput.required = false;
                accountNameInput.required = false;
                paymentMessage.classList.add('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                openCryptoModal();
            } else {
                // No selection - hide everything
                bankTransferFields.classList.add('hidden');
                paymentMessage.classList.add('hidden');
                bankNameInput.required = false;
                accountNameInput.required = false;
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        });

        // Modal Functions
        function openMonifyModal() {
            document.getElementById('monifyModal').classList.remove('hidden');
        }

        function closeMonifyModal() {
            document.getElementById('monifyModal').classList.add('hidden');
            document.getElementById('payment_method').value = '';
        }

        function openCryptoModal() {
            document.getElementById('cryptoModal').classList.remove('hidden');
        }

        function closeCryptoModal() {
            document.getElementById('cryptoModal').classList.add('hidden');
            document.getElementById('payment_method').value = '';
        }

        // Close modals when clicking outside
        document.getElementById('monifyModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMonifyModal();
            }
        });

        document.getElementById('cryptoModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCryptoModal();
            }
        });

        // Copy to clipboard function
        function copyToClipboard(text, message) {
            navigator.clipboard.writeText(text).then(() => {
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: message,
                    toast: true,
                    position: 'top-right',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            }).catch(err => {
                console.error('Failed to copy:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Failed!',
                    text: 'Could not copy to clipboard',
                    toast: true,
                    position: 'top-right',
                    showConfirmButton: false,
                    timer: 2000
                });
            });
        }
        
    </script>

    @include('nav.bar')

</body>

</html>