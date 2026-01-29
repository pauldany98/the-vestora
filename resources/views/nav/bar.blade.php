 <!-- BOTTOM NAVIGATION -->
    <nav class="fixed bottom-0 left-0 right-0 bg-black/90 backdrop-blur-md border-t border-yellow-400/30 z-50">
        <div class="flex justify-around items-center py-3">
            <a href="/" class="flex flex-col  rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition">
                <i class="bx bx-home text-2xl"></i>
                <span class="text-xs mt-1">Home</span>
            </a>
            <a href="{{ route('invest') }}" class="flex flex-col items-center text-yellow-400 hover:text-yellow-300 transition">
                <div class="relative">
                    <div class="w-8 h-8 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-lg flex items-center justify-center shadow-lg border-2 border-yellow-300">
                        <span class="text-black font-bold text-lg">V</span>
                    </div>
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full animate-pulse"></div>
                </div>
                <span class="text-xs mt-1">Order</span>
            </a>
            <button onclick="toggleMenu()" class="flex flex-col items-center text-yellow-400 hover:text-yellow-300 transition relative">
                <i class="bx bx-menu text-2xl"></i>
                <span class="text-xs mt-1">Menu</span>
            </button>
        </div>

        <!-- SUBMENU -->
        <div id="submenu" class="hidden bg-black/95 border-t border-yellow-400/20">
            <div class="grid grid-cols-2 gap-4 p-4">
                <a href="{{ route('invest') }}" class="flex flex-col bg-yellow-400/20 rounded-lg items-center text-yellow-400 hover:text-yellow-300  transition py-3">
                    <i class="bx bx-trending-up text-xl"></i>
                    <span class="text-xs mt-1">Invest</span>
                </a>
                <a href="{{ route('dashboard') }}" class="flex flex-col bg-yellow-400/20 rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition py-3">
                    <i class='bx bxs-dashboard text-xl'></i> 
                    <span class="text-xs mt-1">Dashboard</span>
                </a>
                <a href="{{ route('withdraw') }}" class="flex flex-col bg-yellow-400/20 rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition py-3">
                    <i class="bx bx-minus-circle text-xl"></i>
                    <span class="text-xs mt-1">Withdraw</span>
                </a>
                 <a href="{{ route('deposit') }}" class="flex flex-col bg-yellow-400/20 rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition py-3">
                    <i class="bx bx-plus-circle text-xl"></i>
                    <span class="text-xs mt-1">Deposit</span>
                </a>
                <a href="{{ route('history') }}" class="flex flex-col bg-yellow-400/20 rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition py-3">
                    <i class="bx bx-history text-xl"></i>
                    <span class="text-xs mt-1">History</span>
                </a>
                 <a href="{{ route('profile') }}" class="flex flex-col bg-yellow-400/20 rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition py-3">
                    <i class="bx bx-user text-xl"></i>
                    <span class="text-xs mt-1">Profile</span>
                </a>
            </div>
        </div>
    </nav>

    <script>
        function toggleMenu() {
            const submenu = document.getElementById('submenu');
            submenu.classList.toggle('hidden');
        }
    </script>