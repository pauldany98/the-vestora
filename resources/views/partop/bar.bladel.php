 <!-- BOTTOM NAVIGATION -->
    <nav class="fixed bottom-0 left-0 right-0 bg-black/90 backdrop-blur-md border-t border-yellow-400/30 z-50">
        <div class="flex justify-around items-center py-3">
            <a href="/" class="flex flex-col  rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition">
                <i class="bx bx-home text-2xl"></i>
                <span class="text-xs mt-1">Home</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center text-yellow-400 hover:text-yellow-300 transition">
                <div class="relative">
                    <div class="w-8 h-8 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-lg flex items-center justify-center shadow-lg border-2 border-yellow-300">
                        <span class="text-black font-bold text-lg">V</span>
                    </div>
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full animate-pulse"></div>
                </div>
                <span class="text-xs mt-1">Dashboard</span>
            </a>
            <a href="{{ route('admin.users') }}" class="flex flex-col  rounded-lg items-center text-yellow-400 hover:text-yellow-300 transition">
                <i class="bx bx-user text-2xl"></i>
                <span class="text-xs mt-1">Users</span>
            </a>
        </div>

        
    </nav>

    <script>
        function toggleMenu() {
            const submenu = document.getElementById('submenu');
            submenu.classList.toggle('hidden');
        }
    </script>