<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>VESTORA Mining Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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

    <!-- ================= WITHDRAW PAGE ================= -->
    <section class="py-20 px-6 bg-black/20">
        <h2 class="text-4xl font-bold text-center glow-text mb-14" data-aos="fade-up">
            Withdraw Funds
        </h2>

        @include('nav.alart')
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 p-8 rounded-xl shadow-2xl border border-gray-700" data-aos="fade-up">
                <form id="withdrawForm">
                    <!-- Amount Input -->
                    <div class="mb-6">
                        <label for="amount" class="block text-xl font-semibold mb-2 text-gray-200">Withdrawal Amount</label>
                        <div class="relative">
                            <span class="absolute left-4 top-4 text-gray-400 text-2xl">$</span>
                            <input type="number" id="amount" name="amount" step="0.01" min="1" required placeholder="Enter amount"
                                class="w-full p-4 pl-10 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white placeholder-gray-400 transition duration-200">
                        </div>
                    </div>
                    <!-- Unlock Date Display -->
                    <div id="unlockSection" class="hidden mb-6 p-4 rounded-lg bg-orange-900/20 border-2 border-orange-500">
                        <div class="flex items-start gap-3">
                            <i class='bx bx-lock-open-alt text-orange-400 text-2xl mt-1'></i>
                            <div class="flex-1">
                                <p class="text-orange-300 text-sm font-semibold">Invest Balance Locked</p>
                                <p class="text-gray-300 text-sm mt-1">Your investment will be unlocked on:</p>
                                <p id="unlockDate" class="text-orange-400 text-lg font-bold mt-1"></p>
                                <p id="daysLeft" class="text-gray-400 text-xs mt-1"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Unlocked Success Message -->
                    <div id="unlockedSection" class="hidden mb-6 p-4 rounded-lg bg-green-900/20 border-2 border-green-500">
                        <div class="flex items-start gap-3">
                            <i class='bx bx-check-circle text-green-400 text-2xl mt-1'></i>
                            <div>
                                <p class="text-green-400 text-sm font-semibold">Invest Balance Unlocked!</p>
                                <p class="text-gray-300 text-sm mt-1">Your investment has matured. You can now withdraw from your invest balance.</p>
                            </div>
                        </div>
                    </div>
                    <!-- select balance -->
                    <div class="mb-6">
                        <label for="balance" class="block text-xl font-semibold mb-2 text-gray-200">Select Balance</label>
                        <select name="balance" id="balance" required
                            class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white transition duration-200">
                            <option value="">-- Select Your Balance --</option>
                            <option value="main" disabled>Invest Balance (Locked)</option>
                            <option value="referral">Referral Bonus</option>
                        </select>
                    </div>

                    <!-- Bank Selection -->
                    <div class="mb-6">
                        <label for="bank_code" class="block text-xl font-semibold mb-2 text-gray-200">Select Bank</label>
                        <select name="bank_code" id="bank_code" required
                            class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white transition duration-200">
                            <option value="">-- Select Your Bank --</option>
                            <option value="801" data-name="Abbey Mortgage Bank">Abbey Mortgage Bank</option>
                            <option value="044" data-name="Access Bank">Access Bank</option>
                            <option value="063" data-name="Access Bank (Diamond)">Access Bank (Diamond)</option>
                            <option value="035A" data-name="ALAT by WEMA">ALAT by WEMA</option>
                            <option value="401" data-name="ASO Savings and Loans">ASO Savings and Loans</option>
                            <option value="50931" data-name="Bowen Microfinance Bank">Bowen Microfinance Bank</option>
                            <option value="50823" data-name="CEMCS Microfinance Bank">CEMCS Microfinance Bank</option>
                            <option value="023" data-name="Citibank Nigeria">Citibank Nigeria</option>
                            <option value="559" data-name="Coronation Merchant Bank">Coronation Merchant Bank</option>
                            <option value="050" data-name="Ecobank Nigeria">Ecobank Nigeria</option>
                            <option value="562" data-name="Ekondo Microfinance Bank">Ekondo Microfinance Bank</option>
                            <option value="50126" data-name="Eyowo">Eyowo</option>
                            <option value="070" data-name="Fidelity Bank">Fidelity Bank</option>
                            <option value="51314" data-name="Firmus MFB">Firmus MFB</option>
                            <option value="011" data-name="First Bank of Nigeria">First Bank of Nigeria</option>
                            <option value="214" data-name="First City Monument Bank">First City Monument Bank</option>
                            <option value="501" data-name="FSDH Merchant Bank Limited">FSDH Merchant Bank Limited</option>
                            <option value="00103" data-name="Globus Bank">Globus Bank</option>
                            <option value="058" data-name="Guaranty Trust Bank">Guaranty Trust Bank</option>
                            <option value="51251" data-name="Hackman Microfinance Bank">Hackman Microfinance Bank</option>
                            <option value="50383" data-name="Hasal Microfinance Bank">Hasal Microfinance Bank</option>
                            <option value="030" data-name="Heritage Bank">Heritage Bank</option>
                            <option value="51244" data-name="Ibile Microfinance Bank">Ibile Microfinance Bank</option>
                            <option value="50457" data-name="Infinity MFB">Infinity MFB</option>
                            <option value="301" data-name="Jaiz Bank">Jaiz Bank</option>
                            <option value="082" data-name="Keystone Bank">Keystone Bank</option>
                            <option value="50211" data-name="Kuda Bank">Kuda Bank</option>
                            <option value="90052" data-name="Lagos Building Investment Company Plc.">Lagos Building Investment Company Plc.</option>
                            <option value="50563" data-name="Mayfair MFB">Mayfair MFB</option>
                            <option value="50304" data-name="Mint MFB">Mint MFB</option>
                            <option value="565" data-name="One Finance">One Finance</option>
                            <option value="999991" data-name="PalmPay">PalmPay</option>
                            <option value="526" data-name="Parallex Bank">Parallex Bank</option>
                            <option value="311" data-name="Parkway - ReadyCash">Parkway - ReadyCash</option>
                            <option value="999992" data-name="Opay">Opay(Paycom)</option>
                            <option value="50746" data-name="Petra Mircofinance Bank Plc">Petra Mircofinance Bank Plc</option>
                            <option value="076" data-name="Polaris Bank">Polaris Bank</option>
                            <option value="101" data-name="Providus Bank">Providus Bank</option>
                            <option value="502" data-name="Rand Merchant Bank">Rand Merchant Bank</option>
                            <option value="125" data-name="Rubies MFB">Rubies MFB</option>
                            <option value="51310" data-name="Sparkle Microfinance Bank">Sparkle Microfinance Bank</option>
                            <option value="221" data-name="Stanbic IBTC Bank">Stanbic IBTC Bank</option>
                            <option value="068" data-name="Standard Chartered Bank">Standard Chartered Bank</option>
                            <option value="232" data-name="Sterling Bank">Sterling Bank</option>
                            <option value="100" data-name="Suntrust Bank">Suntrust Bank</option>
                            <option value="302" data-name="TAJ Bank">TAJ Bank</option>
                            <option value="51211" data-name="TCF MFB">TCF MFB</option>
                            <option value="102" data-name="Titan Bank">Titan Bank</option>
                            <option value="032" data-name="Union Bank of Nigeria">Union Bank of Nigeria</option>
                            <option value="033" data-name="United Bank For Africa">United Bank For Africa</option>
                            <option value="215" data-name="Unity Bank">Unity Bank</option>
                            <option value="566" data-name="VFD Microfinance Bank Limited">VFD Microfinance Bank Limited</option>
                            <option value="035" data-name="Wema Bank">Wema Bank</option>
                            <option value="057" data-name="Zenith Bank">Zenith Bank</option>
                        </select>
                    </div>

                    <!-- Account Number Input -->
                    <div class="mb-6">
                        <label for="account_number" class="block text-xl font-semibold mb-2 text-gray-200">Account Number</label>
                        <div class="flex gap-2">
                            <div class="flex-1 relative">
                                <input type="text" name="account_number" id="account_number" maxlength="10" placeholder="Enter 10-digit account number"
                                    class="w-full p-4 rounded-lg bg-gray-700 border-2 border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-white placeholder-gray-400 transition duration-200">
                            </div>
                            <button type="button" id="verifyBtn" onclick="verifyAccount()"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-4 rounded-lg font-bold transition duration-200">
                                Verify
                            </button>
                        </div>
                        <div id="verifyStatus" class="mt-2 text-sm font-semibold"></div>
                    </div>

                    <!-- Hidden Bank Name Input -->
                    <input type="hidden" name="bank_name" id="bank_name">
                    
                    <!-- Hidden Account Number Input -->
                    <input type="hidden" name="account_number" id="hidden_account_number">
                    
                    <!-- Hidden Bank Code Input -->
                    <input type="hidden" name="bank_code" id="hidden_bank_code">
                    
                    <!-- Hidden Account Name Input -->
                    <input type="hidden" name="account_name" id="hidden_account_name">

                    <!-- Account Name Display Section -->
                    <div id="accountNameSection" class="hidden mb-6 p-4 rounded-lg bg-green-900/20 border-2 border-green-500">
                        <label class="block text-xl font-semibold mb-2 text-gray-200">Account Name</label>
                        <div class="p-4 bg-gray-700 rounded-lg border-2 border-green-500/50">
                            <div class="flex items-center gap-3">
                                <i class='bx bx-check-circle text-green-400 text-2xl'></i>
                                <div>
                                    <p class="text-gray-400 text-sm">Verified Account</p>
                                    <p id="account_name" class="text-white text-lg font-semibold"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="button" id="submitBtn" disabled onclick="submitWithdraw()"
                        class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 text-black px-6 py-4 rounded-lg font-bold text-lg hover:from-yellow-600 hover:to-yellow-700 transform hover:scale-105 transition duration-200 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                        Withdraw Funds
                    </button>
                </form>
                <div id="withdrawStatus" class="mt-4 text-sm font-semibold"></div>
            </div>
        </div>
    </section>

    <!-- SCRIPTS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        AOS.init({
            duration: 900,
            once: true
        });

        // Check unlock dates on page load
        document.addEventListener('DOMContentLoaded', function() {
            checkUnlockStatus();
        });

        function checkUnlockStatus() {
            fetch('/api/active-products', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.products && data.products.length > 0) {
                    const now = new Date();
                    let isUnlocked = false;
                    let earliestExpiry = null;

                    // Find the earliest expiry date
                    data.products.forEach(product => {
                        const expiryDate = new Date(product.expires);
                        if (expiryDate <= now) {
                            isUnlocked = true;
                        } else if (!earliestExpiry || expiryDate < earliestExpiry) {
                            earliestExpiry = expiryDate;
                        }
                    });

                    if (isUnlocked) {
                        // Show unlocked message
                        document.getElementById('unlockedSection').classList.remove('hidden');
                        document.getElementById('unlockSection').classList.add('hidden');
                        
                        // Enable Invest Balance option
                        const investOption = document.getElementById('investOption');
                        investOption.disabled = false;
                        investOption.textContent = 'Invest Balance';
                    } else if (earliestExpiry) {
                        // Show unlock date
                        document.getElementById('unlockSection').classList.remove('hidden');
                        document.getElementById('unlockedSection').classList.add('hidden');
                        
                        const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
                        document.getElementById('unlockDate').textContent = earliestExpiry.toLocaleDateString('en-US', options);
                        
                        // Calculate days left
                        const daysLeft = Math.ceil((earliestExpiry - now) / (1000 * 60 * 60 * 24));
                        document.getElementById('daysLeft').textContent = `(${daysLeft} day${daysLeft !== 1 ? 's' : ''} remaining)`;
                    }
                }
            })
            .catch(error => console.error('Error fetching products:', error));
        }

        function verifyAccount() {
            let accountNumber = $('#account_number').val();
            let bankCode = $('#bank_code').val();
            let bankName = $('#bank_code option:selected').data('name');

            // Validation
            if (!bankCode) {
                $('#verifyStatus').text('✗ Please select a bank first').removeClass().addClass('text-red-400');
                return;
            }

            if (accountNumber.length !== 10) {
                $('#verifyStatus').text('✗ Account number must be exactly 10 digits').removeClass().addClass('text-red-400');
                return;
            }

            // Disable verify button and show loading
            $('#verifyBtn').prop('disabled', true).text('Verifying...');
            $('#verifyStatus').text('Verifying account...').removeClass().addClass('text-yellow-400');

            // Send AJAX request
            $.ajax({
                url: '/verify-account',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                data: {
                    account_number: accountNumber,
                    bank_code: bankCode,
                    bank_name: bankName
                },
                success: function(response) {
                    if (response.success) {
                        // Update hidden inputs
                        $('#hidden_account_number').val(response.account_number);
                        $('#hidden_bank_code').val(response.bank_code);
                        $('#hidden_account_name').val(response.account_name);
                        $('#bank_name').val(response.bank_name);

                        // Update account name display
                        $('#account_name').text(response.account_name);
                        $('#accountNameSection').removeClass('hidden');

                        // Enable submit button
                        $('#submitBtn').prop('disabled', false);

                        // Show success message
                        $('#verifyStatus').text('✓ Account verified successfully').removeClass().addClass('text-green-400');
                        $('#verifyBtn').prop('disabled', false).text('Verify');
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Account verification failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    $('#verifyStatus').text('✗ ' + errorMsg).removeClass().addClass('text-red-400');
                    $('#verifyBtn').prop('disabled', false).text('Verify');
                }
            });
        }

        // Handle Enter key in account number field
        $('#account_number').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                verifyAccount();
            }
        });

        function submitWithdraw() {
            let amount = $('#amount').val();
            let balance = $('#balance').val();
            let accountNumber = $('#hidden_account_number').val();
            let bankCode = $('#hidden_bank_code').val();
            let bankName = $('#bank_name').val();
            let accountName = $('#hidden_account_name').val();

            // Validation
            if (!amount || amount < 5000) {
                $('#withdrawStatus').text('✗ Minimum withdrawal amount is 5000 NGN').removeClass().addClass('text-red-400');
                return;
            }

            if (!balance || balance === '') {
                $('#withdrawStatus').text('✗ Please select a balance type').removeClass().addClass('text-red-400');
                return;
            }

            if (!accountName) {
                $('#withdrawStatus').text('✗ Please verify your account first').removeClass().addClass('text-red-400');
                return;
            }

            // Disable submit button and show loading
            $('#submitBtn').prop('disabled', true).text('Processing...');
            $('#withdrawStatus').text('Processing your withdrawal...').removeClass().addClass('text-yellow-400');

            // Send AJAX request
            $.ajax({
                url: '{{ route("withdraw.fund") }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                data: {
                    amount: amount,
                    balance: balance,
                    account_number: accountNumber,
                    bank_code: bankCode,
                    bank_name: bankName,
                    account_name: accountName
                },
                success: function(response) {
                    if (response.success) {
                        // Show SweetAlert success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Withdrawal Successful!',
                            text: response.message,
                            background: '#1a1a1a',
                            color: '#ffffff',
                            confirmButtonColor: '#eab308',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Clear form
                            $('#amount').val('');
                            $('#balance').val('');
                            $('#account_number').val('');
                            $('#bank_code').val('');
                            $('#hidden_account_number').val('');
                            $('#hidden_bank_code').val('');
                            $('#hidden_account_name').val('');
                            $('#bank_name').val('');
                            $('#accountNameSection').addClass('hidden');
                            
                            // Reset button
                            $('#submitBtn').prop('disabled', true).text('Withdraw Funds');
                            
                            // Clear status message
                            $('#withdrawStatus').text('');
                        });
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Withdrawal request failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    $('#withdrawStatus').text('✗ ' + errorMsg).removeClass().addClass('text-red-400');
                    $('#submitBtn').prop('disabled', false).text('Withdraw Funds');
                }
            });
        }
    </script>

    @include('nav.bar')

</body>

</html>