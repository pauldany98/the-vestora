<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vestora | Register</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-gradient-to-br from-[#ff7a18] via-[#ffb347] to-[#ffd700] flex items-center justify-center p-4">

    <!-- Glow Wrapper -->
    <div class="relative max-w-6xl w-full">
        <div class="absolute inset-0 bg-orange-400 blur-3xl opacity-30 rounded-3xl"></div>

        <div class="relative bg-white/95 rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

            <!-- LEFT SIDE -->
            <div class="hidden md:flex flex-col justify-between p-10 bg-gradient-to-br from-orange-700 to-yellow-500 text-white">

                <div>
                    <h1 class="flex items-center gap-3 bg-black/40 px-4 py-2 rounded-xl shadow-lg">
                        <div class="p-2 rounded-xl bg-gradient-to-br from-red-50 to-gray-100 shadow-[0_0_25px_rgba(239,68,68,0.9)]">
                            <img
                                src="{{ asset('image/logo.png') }}"
                                alt="Vestora"
                                class="h-10 w-10">
                        </div>
                        <span class="text-4xl font-extrabold tracking-wide text-white">
                            VESTORA
                        </span>
                    </h1>
                

                    <p class="mt-3 text-lg font-semibold opacity-90">
                        Tycoon Investment Plan
                    </p>

                    <div class="mt-10 space-y-4">
                        <div class="flex items-center gap-4 bg-white/20 p-4 rounded-xl backdrop-blur-sm shadow-lg">
                            <i class="bx bx-wallet text-2xl text-yellow-300"></i>
                            <span>Minimum Deposit: <b>₦3,000</b></span>
                        </div>

                        <div class="flex items-center gap-4 bg-white/20 p-4 rounded-xl backdrop-blur-sm shadow-lg">
                            <i class="bx bx-trending-up text-2xl text-yellow-300"></i>
                            <span>Daily Income & Fast Withdrawals</span>
                        </div>

                        <div class="flex items-center gap-4 bg-white/20 p-4 rounded-xl backdrop-blur-sm shadow-lg">
                            <i class="bx bx-share-alt text-2xl text-yellow-300"></i>
                            <span>Referral Bonus up to <b>20%</b></span>
                        </div>
                    </div>
                </div>

                <p class="text-sm opacity-80">
                    Secure • Transparent • High Performance
                </p>
            </div>

            <!-- RIGHT SIDE -->
            <div class="p-8 md:p-12">
                <h2 class="text-3xl font-bold text-gray-800">
                    Create Account
                </h2>
                <p class="text-gray-500 mt-2">
                    Start your wealth journey with Vestora
                </p>
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="mt-8 space-y-5" method="POST" action="{{ route('register') }}">
                    @csrf

                    @php
                if(isset($_GET['id'])){
                $ref = $_GET['id'];
                $act = null;
                }else {
                $ref = null;
                $act = 'readonly';
                }

                @endphp

                    <!-- Input -->
                    <div class="relative">
                        <i class="bx bx-box absolute left-4 top-1/2 -translate-y-1/2 text-orange-500"></i>
                        <input type="text" placeholder="User Name" name="username"
                        value="{{ old('username') }}"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-orange-500 focus:outline-none shadow-sm">
                    </div>

                    <div class="relative">
                        <i class="bx bx-user absolute left-4 top-1/2 -translate-y-1/2 text-orange-500"></i>
                        <input type="text" placeholder="Full Name" name="name"
                        value="{{ old('name') }}"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-orange-500 focus:outline-none shadow-sm">
                    </div>

                    <div class="relative">
                        <i class="bx bx-envelope absolute left-4 top-1/2 -translate-y-1/2 text-orange-500"></i>
                        <input type="email" placeholder="Email Address" name="email" 
                        value="{{ old('email') }}"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-orange-500 focus:outline-none shadow-sm">
                    </div>

                    <div class="relative">
                        <i class="bx bx-phone absolute left-4 top-1/2 -translate-y-1/2 text-orange-500"></i>
                        <input type="tel" placeholder="Phone Number" name="phone"
                        value="{{ old('phone') }}"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-orange-500 focus:outline-none shadow-sm">
                    </div>

                    <div class="relative">
                        <i class="bx bx-code absolute left-4 top-1/2 -translate-y-1/2 text-orange-500"></i>
                        <input type="text" placeholder="Referral Code (optional)" name="code" readonly
                        value="{{$ref}}" 
                            class="w-full pl-11 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-orange-500 focus:outline-none shadow-sm">
                    </div>

                    <div class="relative">
                        <!-- Lock icon -->
                        <i class="bx bx-lock-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-500"></i>

                        <!-- Password input -->
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Password"
                            class="w-full pl-11 pr-12 py-3 rounded-xl border focus:ring-2 focus:ring-orange-500 focus:outline-none shadow-sm">

                        <!-- Eye toggle -->
                        <i
                            id="togglePassword"
                            class="bx bx-show absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 cursor-pointer hover:text-orange-500 transition"></i>
                    </div>

                    <!-- CTA -->
                    <button
                        class="w-full relative overflow-hidden bg-gradient-to-r from-orange-600 to-yellow-500 text-white py-3 rounded-xl font-bold text-lg shadow-[0_0_30px_rgba(255,165,0,0.6)] hover:shadow-[0_0_45px_rgba(255,165,0,0.9)] transition-all">
                        <i class="bx bx-log-in-circle mr-2"></i>
                        Create Account
                    </button>
                </form>

                <p class="text-center text-sm text-gray-600 mt-6">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-orange-600 font-semibold hover:underline">
                        Login
                    </a>
                </p>
            </div>

        </div>
    </div>

</body>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';
        togglePassword.classList.toggle('bx-show');
        togglePassword.classList.toggle('bx-hide');
    });
</script>

</html>