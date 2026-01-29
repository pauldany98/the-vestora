<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VESTORA - User Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #020617, #000);
        }

        .glow {
            box-shadow: 0 0 25px rgba(255, 165, 0, 0.45);
        }

        .card-glow:hover {
            box-shadow: 0 0 35px rgba(255, 180, 0, 0.7);
            transform: translateY(-6px);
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
                <a href="/dashboard" class="text-2xl text-yellow-400"><i class="bx bx-arrow-back"></i></a>
                <span class="text-3xl font-bold text-yellow-300 ml-4">VESTORA</span>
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

    @php 
        $referralsCount = \App\Models\User::where('referred_by', Auth::user()->referral_id)->count();
    @endphp

    <main class="max-w-7xl mx-auto px-6 py-3 pt-24 space-y-6">

        <!-- PROFILE HEADER -->
        <section data-aos="zoom-in" class="bg-black/80 p-8 rounded-xl border border-yellow-400/20 glow">
            <div class="grid md:grid-cols-4 gap-6 items-center">
                <!-- Profile Image -->
                <div class="flex justify-center md:col-span-1">
                    <div class="relative">
                        <img src="{{ asset('image/logo.png') }}" 
                            class="w-32 h-32 rounded-full border-4 border-yellow-400 object-cover"
                            alt="Profile">
                        <span class="absolute bottom-0 right-0 w-6 h-6 bg-green-400 rounded-full border-2 border-black"></span>
                    </div>
                </div>

                <!-- Profile Info -->
                <div class="md:col-span-3">
                    <h2 class="text-4xl font-bold text-yellow-400 mb-2">{{ Auth::user()->name ?? Auth::user()->username }}</h2>
                    <p class="text-gray-300 mb-4"><i class="bx bx-envelope mr-2"></i>{{ Auth::user()->email }}</p>
                    <p class="text-gray-300 mb-4"><i class="bx bx-user mr-2"></i>Member ID: <span class="text-yellow-400">{{ Auth::user()->id }}</span></p>
                    <p class="text-gray-300 mb-4"><i class="bx bx-calendar mr-2"></i>Joined: <span class="text-yellow-400">{{ Auth::user()->created_at->format('M d, Y') }}</span></p>
                    
                    <div class="flex gap-3 mt-6">
                        <button onclick="openEditModal()" class="bg-yellow-400 text-black px-6 py-2 rounded-lg font-semibold hover:bg-yellow-500 transition flex items-center gap-2">
                            <i class="bx bx-pencil"></i> Edit Profile
                        </button>
                        <button onclick="openInvestmentReportModal()" class="bg-black/50 border border-yellow-400/30 text-yellow-400 px-6 py-2 rounded-lg font-semibold hover:bg-black/70 transition flex items-center gap-2">
                            <i class="bx bx-download"></i> Investment Report
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- STATS SECTION -->
        <section class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div data-aos="zoom-in" class="bg-black/50 p-4 rounded-xl border border-green-400/30">
                <p class="text-sm text-gray-400">Total Invested</p>
                <h2 class="text-3xl font-extrabold text-green-400 mt-2">₦{{ number_format(Auth::user()->balance ?? 0) }}</h2>
            </div>

            <div data-aos="zoom-in" data-aos-delay="100" class="bg-black/50 p-4 rounded-xl border border-blue-400/30">
                <p class="text-sm text-gray-400">Total Earnings</p>
                <h2 class="text-3xl font-extrabold text-blue-400 mt-2">₦{{ number_format(Auth::user()->withdraw ?? 0) }}</h2>
            </div>

            <div data-aos="zoom-in" data-aos-delay="200" class="bg-black/50 p-4 rounded-xl border border-purple-400/30">
                <p class="text-sm text-gray-400">Referral Earnings</p>
                <h2 class="text-3xl font-extrabold text-purple-400 mt-2">₦{{ number_format(Auth::user()->referral ?? 0) }}</h2>
            </div>

            <div data-aos="zoom-in" data-aos-delay="300" class="bg-black/50 p-4 rounded-xl border border-orange-400/30">
                <p class="text-sm text-gray-400">Recharge Balance</p>
                <h2 class="text-3xl font-extrabold text-orange-400 mt-2">₦{{ number_format(Auth::user()->recharge ?? 0) }}</h2>
            </div>
        </section>

        <!-- PROFILE DETAILS -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Personal Information -->
            <div data-aos="fade-up" class="bg-black/50 p-6 rounded-xl border border-yellow-400/20">
                <h3 class="text-xl font-bold mb-4 text-yellow-400 flex items-center gap-2">
                    <i class="bx bx-user-circle"></i> Personal Information
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-400">Full Name</p>
                        <p class="text-white font-semibold">{{ Auth::user()->name ?? 'Not Set' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Username</p>
                        <p class="text-white font-semibold">{{ Auth::user()->username }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Email Address</p>
                        <p class="text-white font-semibold" id="maskedEmail"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Phone Number</p>
                        <p class="text-white font-semibold">{{ Auth::user()->phone ?? 'Not Set' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Country</p>
                        <p class="text-white font-semibold">{{ Auth::user()->country ?? 'Not Set' }}</p>
                    </div>
                </div>
            </div>

            <!-- Account Status -->
            <div data-aos="fade-up" data-aos-delay="100" class="bg-black/50 p-6 rounded-xl border border-yellow-400/20">
                <h3 class="text-xl font-bold mb-4 text-yellow-400 flex items-center gap-2">
                    <i class="bx bx-shield-alt"></i> Account Status
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center pb-3 border-b border-yellow-400/10">
                        <span class="text-gray-400">Account Status</span>
                        <span class="bg-green-400/20 text-green-400 px-3 py-1 rounded-full text-sm font-semibold">Active</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-yellow-400/10">
                        <span class="text-gray-400">Member Since</span>
                        <span class="text-white font-semibold">{{ Auth::user()->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-yellow-400/10">
                        <span class="text-gray-400">Email Verified</span>
                        <span class="bg-green-400/20 text-green-400 px-3 py-1 rounded-full text-sm font-semibold">Yes</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-yellow-400/10">
                        <span class="text-gray-400">2FA Enabled</span>
                        <span class="bg-orange-400/20 text-orange-400 px-3 py-1 rounded-full text-sm font-semibold">Disabled</span>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <span class="text-gray-400">Account Type</span>
                        <span class="text-yellow-400 font-semibold">Premium</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- REFERRAL INFORMATION -->
        <section data-aos="fade-up" class="bg-black/50 p-6 rounded-xl border border-yellow-400/20">
            <h3 class="text-xl font-bold mb-4 text-yellow-400 flex items-center gap-2">
                <i class="bx bx-group"></i> Referral Information
            </h3>
            <div class="grid md:grid-cols-3 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-400">Your Referral ID</p>
                    <p class="text-2xl font-bold text-yellow-400">{{ Auth::user()->referral_id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Referrals</p>
                    <p class="text-2xl font-bold text-green-400">{{ $referralsCount }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Referral Commission Rate</p>
                    <p class="text-2xl font-bold text-blue-400">30%</p>
                </div>
            </div>
            <div>
                <p class="text-sm text-gray-400 mb-2">Your Referral Link</p>
                <div class="flex gap-2">
                    <input id="refLink" class="flex-1 bg-black border border-yellow-400/30 p-3 rounded-lg text-sm"
                        readonly value="{{ env('APP_URL') }}/register?id={{ Auth::user()->referral_id }}">
                    <button onclick="copyRefLink()" class="bg-yellow-400 text-black px-5 rounded-lg font-semibold hover:bg-yellow-500 transition">
                        Copy
                    </button>
                </div>
            </div>
        </section>
<!-- SECURITY SETTINGS -->
        <section data-aos="fade-up" class="bg-black/50 p-6 rounded-xl border border-yellow-400/20 mb-12">
            <h3 class="text-xl font-bold mb-4 text-yellow-400 flex items-center gap-2">
                <i class="bx bx-lock"></i> Security Settings
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center pb-3 border-b border-yellow-400/10">
                    <span class="text-gray-300">Change Password</span>
                    <button onclick="openPasswordModal()" class="bg-yellow-400 text-black px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-500 transition">
                        Update
                    </button>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-yellow-400/10">
                    <span class="text-gray-300">Enable Two-Factor Authentication</span>
                    <button onclick="enable2FA()" class="bg-orange-400 text-black px-4 py-2 rounded-lg text-sm font-semibold hover:bg-orange-500 transition">
                        Enable
                    </button>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">View Referral History</span>
                    <button onclick="openReferralModal()" class="bg-black/50 border border-yellow-400/30 text-yellow-400 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-black/70 transition">
                        View
                    </button>
                </div>
            </div>
        </section>
        @php 
        App\Models\Hisotry::where('user_id', auth()->id())->get()->take( 5 );
        @endphp
        <!-- RECENT ACTIVITY -->
        <section data-aos="fade-up" class="bg-black/50 p-6 rounded-xl border border-yellow-400/20">
            <h3 class="text-xl font-bold mb-4 text-yellow-400 flex items-center gap-2">
                <i class="bx bx-history"></i> Recent Activity
            </h3>
            <div id="recentActivity" class="space-y-3">
                <div class="text-center text-gray-400">
                    <i class="bx bx-loader-circle animate-spin text-2xl text-yellow-400"></i>
                    <p class="mt-2">Loading transactions...</p>
                </div>
            </div>
        </section>

        

    </main>

    <!-- INVESTMENT REPORT MODAL -->
    <div id="reportModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-black/90 border border-yellow-400/30 rounded-xl w-full max-w-3xl mx-4 max-h-96 overflow-y-auto">
            <!-- Modal Header -->
            <div class="sticky top-0 bg-black/95 p-6 border-b border-yellow-400/20 flex justify-between items-center">
                <h3 class="text-xl font-bold text-yellow-400 flex items-center gap-2">
                    <i class="bx bx-line-chart"></i> Daily Profit Report
                </h3>
                <button onclick="closeInvestmentReportModal()" class="text-yellow-400 text-2xl hover:text-yellow-500">
                    ×
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6">
                <div id="reportContent" class="space-y-3">
                    <div class="text-center text-gray-400">
                        <i class="bx bx-loader-circle animate-spin text-2xl text-yellow-400"></i>
                        <p class="mt-2">Loading investment report...</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="sticky bottom-0 bg-black/95 p-6 border-t border-yellow-400/20 flex justify-end gap-3">
                <button onclick="downloadReport()" class="bg-yellow-400 text-black px-6 py-2 rounded-lg font-semibold hover:bg-yellow-500 transition flex items-center gap-2">
                    <i class="bx bx-download"></i> Download
                </button>
                <button onclick="closeInvestmentReportModal()" class="bg-black/50 border border-yellow-400/30 text-yellow-400 px-6 py-2 rounded-lg font-semibold hover:bg-black/70 transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- PASSWORD CHANGE MODAL -->
    <div id="passwordModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-black/90 border border-yellow-400/30 rounded-xl w-full max-w-md mx-4">
            <!-- Modal Header -->
            <div class="bg-black/95 p-6 border-b border-yellow-400/20 flex justify-between items-center">
                <h3 class="text-xl font-bold text-yellow-400 flex items-center gap-2">
                    <i class="bx bx-lock"></i> Change Password
                </h3>
                <button onclick="closePasswordModal()" class="text-yellow-400 text-2xl hover:text-yellow-500">
                    ×
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6">
                <form id="passwordForm">
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm text-gray-400 block mb-2">New Password</label>
                            <input type="password" id="newPassword" class="w-full bg-black/50 border border-yellow-400/30 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-yellow-400 transition" placeholder="Enter new password" required>
                        </div>
                        <div>
                            <label class="text-sm text-gray-400 block mb-2">Confirm Password</label>
                            <input type="password" id="confirmPassword" class="w-full bg-black/50 border border-yellow-400/30 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-yellow-400 transition" placeholder="Confirm new password" required>
                        </div>
                    </div>
                    <div id="passwordError" class="hidden text-red-400 text-sm mt-3 p-3 bg-red-400/10 rounded-lg"></div>
                    <div id="passwordSuccess" class="hidden text-green-400 text-sm mt-3 p-3 bg-green-400/10 rounded-lg"></div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="bg-black/95 p-6 border-t border-yellow-400/20 flex justify-end gap-3">
                <button onclick="closePasswordModal()" class="bg-black/50 border border-yellow-400/30 text-yellow-400 px-6 py-2 rounded-lg font-semibold hover:bg-black/70 transition">
                    Cancel
                </button>
                <button onclick="changePassword()" class="bg-yellow-400 text-black px-6 py-2 rounded-lg font-semibold hover:bg-yellow-500 transition">
                    Update Password
                </button>
            </div>
        </div>
    </div>

    <!-- REFERRAL MODAL -->
    <div id="referralModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-black/90 border border-yellow-400/30 rounded-xl w-full max-w-2xl mx-4 max-h-96 overflow-y-auto">
            <!-- Modal Header -->
            <div class="sticky top-0 bg-black/95 p-6 border-b border-yellow-400/20 flex justify-between items-center">
                <h3 class="text-xl font-bold text-yellow-400 flex items-center gap-2">
                    <i class="bx bx-group"></i> Your Referrals
                </h3>
                <button onclick="closeReferralModal()" class="text-yellow-400 text-2xl hover:text-yellow-500">
                    ×
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6">
                <div id="referralList" class="space-y-3">
                    <div class="text-center text-gray-400">
                        <i class="bx bx-loader-circle animate-spin text-2xl text-yellow-400"></i>
                        <p class="mt-2">Loading referrals...</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="sticky bottom-0 bg-black/95 p-6 border-t border-yellow-400/20 flex justify-end gap-3">
                <button onclick="closeReferralModal()" class="bg-black/50 border border-yellow-400/30 text-yellow-400 px-6 py-2 rounded-lg font-semibold hover:bg-black/70 transition">
                    Close
                </button>
            </div>
        </div>
    </div><br>
<br>
<br>




    <!-- SCRIPTS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'notification-toast';
            notification.innerHTML = `<i class="bx bx-check-circle"></i> ${message}`;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('hide');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        function copyRefLink() {
            navigator.clipboard.writeText(document.getElementById("refLink").value);
            showNotification("Referral link copied!");
        }

        function openEditModal() {
            showNotification("Edit profile feature coming soon!");
        }

        function openPasswordModal() {
            document.getElementById('passwordModal').classList.remove('hidden');
            document.getElementById('passwordForm').reset();
            document.getElementById('passwordError').classList.add('hidden');
            document.getElementById('passwordSuccess').classList.add('hidden');
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').classList.add('hidden');
        }

        function changePassword() {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const errorDiv = document.getElementById('passwordError');
            const successDiv = document.getElementById('passwordSuccess');

            errorDiv.classList.add('hidden');
            successDiv.classList.add('hidden');

            if (newPassword !== confirmPassword) {
                errorDiv.textContent = 'New passwords do not match!';
                errorDiv.classList.remove('hidden');
                return;
            }

            if (newPassword.length < 8) {
                errorDiv.textContent = 'Password must be at least 8 characters long!';
                errorDiv.classList.remove('hidden');
                return;
            }

            // Get CSRF token from meta tag
            const token = document.querySelector('meta[name="csrf-token"]')?.content || 
                         document.querySelector('input[name="_token"]')?.value;

            // Send password change request
            fetch('/change-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successDiv.textContent = 'Password changed successfully!';
                    successDiv.classList.remove('hidden');
                    document.getElementById('passwordForm').reset();
                    setTimeout(() => {
                        closePasswordModal();
                        showNotification('Password updated successfully!');
                    }, 2000);
                } else {
                    errorDiv.textContent = data.message || 'Failed to change password';
                    errorDiv.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorDiv.textContent = 'An error occurred while changing password';
                errorDiv.classList.remove('hidden');
            });
        }

        function enable2FA() {
            showNotification("Two-factor authentication setup coming soon!");
        }

        function openReferralModal() {
            document.getElementById('referralModal').classList.remove('hidden');
            loadReferrals();
        }

        function closeReferralModal() {
            document.getElementById('referralModal').classList.add('hidden');
        }

        function loadReferrals() {
            // Fetch referrals from backend
            fetch('/api/referrals', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                displayReferrals(data.referrals || []);
            })
            .catch(error => {
                console.error('Error loading referrals:', error);
                document.getElementById('referralList').innerHTML = `
                    <div class="text-center text-red-400 py-6">
                        <i class="bx bx-error text-2xl"></i>
                        <p class="mt-2">Failed to load referrals</p>
                    </div>
                `;
            });
        }

        function displayReferrals(referrals) {
            const referralList = document.getElementById('referralList');
            
            if (referrals.length === 0) {
                referralList.innerHTML = `
                    <div class="text-center text-gray-400 py-8">
                        <i class="bx bx-user-plus text-4xl opacity-50"></i>
                        <p class="mt-3 text-lg">No referrals yet</p>
                        <p class="text-sm mt-1">Share your referral link to earn commissions!</p>
                    </div>
                `;
                return;
            }

            referralList.innerHTML = referrals.map((ref, index) => {
                const investmentsList = ref.investments && ref.investments.length > 0
                    ? ref.investments.map(inv => `
                        <div class="bg-black/30 p-2 rounded text-xs mb-1">
                            <div class="flex justify-between">
                                <span class="text-gray-300">${inv.name}</span>
                                <span class="text-yellow-400 font-semibold">₦${Number(inv.price).toLocaleString()}</span>
                            </div>
                            <div class="flex justify-between text-gray-500 mt-1">
                                <span>Daily: ₦${Number(inv.daily).toLocaleString()}</span>
                                <span>Duration: ${inv.duration} days</span>
                            </div>
                        </div>
                    `).join('')
                    : '<p class="text-gray-500 text-xs">No investments yet</p>';

                return `
                    <div class="bg-black/50 border border-yellow-400/20 p-4 rounded-lg mb-3">
                        <!-- Header -->
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="text-yellow-400 font-bold">#${index + 1}</span>
                                    <p class="text-white font-semibold">${ref.name || ref.username}</p>
                                    <span class="bg-green-400/20 text-green-400 text-xs px-2 py-1 rounded">Active</span>
                                </div>
                                <p class="text-gray-400 text-sm mb-1"><i class="bx bx-envelope"></i> ${ref.email}</p>
                                <p class="text-gray-400 text-sm"><i class="bx bx-calendar"></i> Joined ${formatDate(ref.created_at)}</p>
                            </div>
                        </div>

                        <!-- Commission Row -->
                        <div class="grid grid-cols-3 gap-2 mb-3 pb-3 border-b border-yellow-400/10">
                            <div>
                                <p class="text-xs text-gray-400">Investment Packages</p>
                                <p class="text-sm font-bold text-green-400">Total Packages (${ref.investment_count})</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Commission Due</p>
                                <p class="text-sm font-bold text-blue-400">30%</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Total Invested</p>
                                <p class="text-sm font-bold text-purple-400">₦${ref.total_invested ? Number(ref.total_invested).toLocaleString() : '0'}</p>
                            </div>
                        </div>

                        <!-- Investment Packages -->
                        
                    </div>
                `;
            }).join('');
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const today = new Date();
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            
            if (date.toDateString() === today.toDateString()) {
                return 'Today';
            } else if (date.toDateString() === yesterday.toDateString()) {
                return 'Yesterday';
            } else {
                return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            }
        }

        // Close modal when clicking outside of it
        document.getElementById('referralModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeReferralModal();
            }
        });

        // Mask email function
        function maskEmail(email) {
            const [localPart, domain] = email.split('@');
            const visibleChars = Math.ceil(localPart.length / 3);
            const maskedLocal = localPart.substring(0, visibleChars) + '*'.repeat(localPart.length - visibleChars * 2) + localPart.substring(localPart.length - visibleChars);
            return maskedLocal + '@' + domain;
        }

        // Load recent activity on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Mask email
            const email = '{{ Auth::user()->email }}';
            document.getElementById('maskedEmail').textContent = maskEmail(email);
            
            loadRecentActivity();
        });

        // Close password modal when clicking outside of it
        document.getElementById('passwordModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closePasswordModal();
            }
        });

        function loadRecentActivity() {
            fetch('/api/recent-activity', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                displayRecentActivity(data.transactions || []);
            })
            .catch(error => {
                console.error('Error loading transactions:', error);
                document.getElementById('recentActivity').innerHTML = `
                    <div class="text-center text-red-400 py-6">
                        <i class="bx bx-error text-2xl"></i>
                        <p class="mt-2">Failed to load transactions</p>
                    </div>
                `;
            });
        }

        function displayRecentActivity(transactions) {
            const activityDiv = document.getElementById('recentActivity');
            
            if (transactions.length === 0) {
                activityDiv.innerHTML = `
                    <div class="text-center text-gray-400 py-8">
                        <i class="bx bx-inbox text-4xl opacity-50"></i>
                        <p class="mt-3 text-lg">No transactions yet</p>
                        <p class="text-sm mt-1">Your activity will appear here</p>
                    </div>
                `;
                return;
            }

            activityDiv.innerHTML = transactions.map(trans => {
                let icon = 'bx-wallet';
                let color = 'text-gray-400';
                let label = trans.action || trans.type;

                if (trans.type === 'investment' || trans.action?.toLowerCase().includes('invest')) {
                    icon = 'bx-line-chart';
                    color = 'text-green-400';
                    label = trans.action || 'Investment Made';
                } else if (trans.type === 'withdrawal' || trans.action?.toLowerCase().includes('withdraw')) {
                    icon = 'bx-transfer';
                    color = 'text-red-400';
                    label = trans.action || 'Withdrawal Processed';
                } else if (trans.type === 'commission' || trans.type === 'referral' || trans.action?.toLowerCase().includes('commission')) {
                    icon = 'bx-gift';
                    color = 'text-blue-400';
                    label = trans.action || 'Commission Earned';
                } else if (trans.type === 'deposit' || trans.action?.toLowerCase().includes('deposit')) {
                    icon = 'bx-download';
                    color = 'text-yellow-400';
                    label = trans.action || 'Deposit Made';
                }

                const amountColor = trans.amount > 0 ? 'text-green-400' : 'text-red-400';
                const amountSign = trans.amount > 0 ? '' : '';
                const statusBadge = trans.status ? `<span class="text-xs ${trans.status === 'completed' ? 'text-green-400' : 'text-yellow-400'}">(${trans.status})</span>` : '';

                return `
                    <div class="flex justify-between items-center pb-3 border-b border-yellow-400/10 last:border-b-0">
                        <div class="flex items-center gap-3 flex-1">
                            <i class="bx ${icon} ${color} text-xl"></i>
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="text-white font-semibold">${label}</p>
                                    ${statusBadge}
                                </div>
                                <p class="text-xs text-gray-500">${formatTimeAgo(trans.date)}</p>
                                ${trans.bank_name ? `<p class="text-xs text-gray-500">${trans.bank_name} - ${trans.account_name}</p>` : ''}
                            </div>
                        </div>
                        <span class="${amountColor} font-bold">₦${amountSign}${Number(trans.amount).toLocaleString()}</span>
                    </div>
                `;
            }).join('');
        }

        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            if (seconds < 60) return 'Just now';
            if (seconds < 3600) return Math.floor(seconds / 60) + 'min ago';
            if (seconds < 86400) return Math.floor(seconds / 3600) + 'h ago';
            if (seconds < 604800) return Math.floor(seconds / 86400) + 'd ago';
            
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }

        // Investment Report Functions
        async function openInvestmentReportModal() {
            const modal = document.getElementById('reportModal');
            const content = document.getElementById('reportContent');
            modal.classList.remove('hidden');

            try {
                const token = document.querySelector('meta[name="csrf-token"]').content;
                const response = await fetch('/api/investment-report', {
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) throw new Error('Failed to fetch report');
                
                const data = await response.json();
                displayInvestmentReport(data.balances);
            } catch (error) {
                content.innerHTML = `
                    <div class="text-center text-red-400">
                        <i class="bx bx-error-circle text-3xl"></i>
                        <p class="mt-2">${error.message}</p>
                    </div>
                `;
            }
        }

        function closeInvestmentReportModal() {
            const modal = document.getElementById('reportModal');
            modal.classList.add('hidden');
        }

        function displayInvestmentReport(balances) {
            const content = document.getElementById('reportContent');
            
            if (!balances || balances.length === 0) {
                content.innerHTML = `
                    <div class="text-center text-gray-400 py-8">
                        <i class="bx bx-inbox text-3xl"></i>
                        <p class="mt-2">No daily profit records found</p>
                    </div>
                `;
                return;
            }

            // Group by date and calculate totals
            const groupedByDate = {};
            let grandTotal = 0;

            balances.forEach(balance => {
                const date = new Date(balance.created_at).toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });

                if (!groupedByDate[date]) {
                    groupedByDate[date] = {
                        date: date,
                        records: [],
                        total: 0
                    };
                }

                groupedByDate[date].records.push(balance);
                groupedByDate[date].total += parseFloat(balance.amount);
                grandTotal += parseFloat(balance.amount);
            });

            // Render the report
            const reportHTML = Object.values(groupedByDate)
                .reverse()
                .map(group => `
                    <div class="bg-black/50 border border-yellow-400/20 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-3 pb-2 border-b border-yellow-400/10">
                            <h4 class="text-yellow-400 font-semibold">${group.date}</h4>
                            <span class="text-green-400 font-bold">₦${Number(group.total).toLocaleString()}</span>
                        </div>
                        <div class="space-y-2">
                            ${group.records.map(record => `
                                <div class="flex justify-between items-center text-sm">
                                    <div class="flex-1">
                                        <p class="text-gray-300">${capitalizeWord(record.type)}</p>
                                        <p class="text-xs text-gray-500">${new Date(record.created_at).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })}</p>
                                    </div>
                                    <span class="text-green-400 font-semibold">₦${Number(record.amount).toLocaleString()}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `).join('');

            content.innerHTML = `
                ${reportHTML}
                <div class="bg-yellow-400/10 border border-yellow-400/30 rounded-lg p-4 mt-6">
                    <div class="flex justify-between items-center">
                        <span class="text-yellow-400 font-semibold">Total Daily Profit</span>
                        <span class="text-yellow-400 text-2xl font-bold">₦${Number(grandTotal).toLocaleString()}</span>
                    </div>
                </div>
            `;
        }

        function capitalizeWord(word) {
            return word.charAt(0).toUpperCase() + word.slice(1);
        }

        function downloadReport() {
            const rows = [];
            document.querySelectorAll('#reportContent [class*="bg-black/50"]').forEach(group => {
                const dateText = group.querySelector('.text-yellow-400.font-semibold').textContent;
                const records = group.querySelectorAll('div.flex.justify-between.text-sm');
                records.forEach(record => {
                    const description = record.querySelector('.text-gray-300').textContent;
                    const amount = record.querySelector('.text-green-400').textContent;
                    rows.push([dateText, description, amount]);
                });
            });

            if (rows.length === 0) return;

            let csv = 'Date,Description,Amount\n';
            rows.forEach(row => {
                csv += row.map(cell => `"${cell}"`).join(',') + '\n';
            });

            const element = document.createElement('a');
            element.setAttribute('href', 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv));
            element.setAttribute('download', `investment-report-${new Date().toISOString().split('T')[0]}.csv`);
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }
    </script>

    @include('nav.bar')

</body>

</html>