<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>VESTORA - Admin Dashboard</title>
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

        /* Premium Card Styles */
        .premium-card {
            background: linear-gradient(135deg, rgba(31, 41, 55, 0.8), rgba(17, 24, 39, 0.8));
            border: 1px solid rgba(251, 191, 36, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .premium-card:hover {
            border-color: rgba(251, 191, 36, 0.5);
            box-shadow: 0 0 30px rgba(251, 191, 36, 0.3), inset 0 1px 1px rgba(255, 255, 255, 0.1);
            transform: translateY(-8px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #d1d5db;
            font-size: 0.95rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.2), rgba(245, 158, 11, 0.1));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .icon-box i {
            font-size: 1.8rem;
            color: #fbbf24;
        }

        /* Table Premium Styles */
        .premium-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            background: linear-gradient(135deg, rgba(31, 41, 55, 0.5), rgba(17, 24, 39, 0.5));
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(251, 191, 36, 0.15);
        }

        .premium-table thead {
            background: linear-gradient(90deg, rgba(251, 191, 36, 0.1), rgba(245, 158, 11, 0.05));
            border-bottom: 2px solid rgba(251, 191, 36, 0.2);
        }

        .premium-table th {
            padding: 16px 20px;
            text-align: left;
            color: #fbbf24;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .premium-table td {
            padding: 16px 20px;
            color: #e5e7eb;
            border-bottom: 1px solid rgba(251, 191, 36, 0.08);
            font-weight: 500;
        }

        .premium-table tbody tr {
            transition: all 0.3s ease;
            background: transparent;
        }

        .premium-table tbody tr:hover {
            background: rgba(251, 191, 36, 0.05);
            border-left: 3px solid #fbbf24;
        }

        .premium-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Action Buttons */
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            margin: 0 4px;
            gap: 6px;
        }

        .btn-approve {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-approve:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .btn-reject {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-reject:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }

        /* Section Title */
        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .section-subtitle {
            color: #9ca3af;
            font-size: 0.95rem;
        }

        /* Animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-in {
            animation: slideInUp 0.6s ease-out;
        }

        /* Floating particles */
        .particle {
            position: absolute;
            background: hsla(43, 100%, 50%, 0.40);
            border-radius: 50%;
            animation: float 12s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            50% {
                opacity: 0.5;
            }
            100% {
                transform: translateY(-120vh) translateX(40px);
                opacity: 0;
            }
        }
    </style>
</head>

<body class="text-white overflow-x-hidden">

    <!-- PARTICLES BACKGROUND -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <script>
            for (let i = 0; i < 30; i++) {
                document.write(`<span class="particle" style="
            width:${Math.random()*6+4}px;
            height:${Math.random()*6+4}px;
            left:${Math.random()*100}%;
            bottom:-10%;
            animation-duration:${Math.random()*10+8}s;
        "></span>`);
            }
        </script>
    </div>

    <!-- HEADER -->
    <header class="fixed top-0 w-full bg-black/90 backdrop-blur-lg z-50 border-b border-yellow-400/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
           <div class="flex items-center gap-3">
                <img src="{{ asset('image/logo.png') }}" alt="Vestora Logo" class="h-10 w-10 rounded-lg">
                <div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-yellow-400 to-yellow-500 bg-clip-text text-transparent">VESTORA</span>
                    <p class="text-xs text-gray-500">Admin Panel</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-sm text-gray-400 text-right">
                    Welcome back, <br><span class="text-yellow-400 font-semibold">{{ Auth::user()->username }}</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center font-bold">
                    {{ substr(Auth::user()->username, 0, 1) }}
                </div>
            </div>
        </div>
    </header>

    
    <!-- MAIN CONTENT -->
    <main class="pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Statistics Section -->
            @if (Session::has('massage'))
                <div class="mb-6 p-4 rounded-lg bg-green-400/10 border border-green-400/30 text-green-400 flex items-center gap-3 animate-in">
                    <i class="bx bx-check-circle text-xl"></i>
                    <span class="font-medium">{{ Session::get('massage') }}</span>
                </div>
            @endif
            @if (Session::has('error'))
                <div class="mb-6 p-4 rounded-lg bg-red-400/10 border border-red-400/30 text-red-400 flex items-center gap-3 animate-in">
                    <i class="bx bx-error-circle text-xl"></i>
                    <span class="font-medium">{{ Session::get('error') }}</span>
                </div>  
            @endif
            

            <!-- Users List Section -->
            <section class="animate-in" style="animation-delay: 0.2s;">
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <i class="bx bx-user text-3xl text-yellow-400"></i>
                        <h2 class="section-title">Users</h2>
                    </div>
                    <p class="section-subtitle">List of registered users. Click Edit to modify balance and details.</p>
                </div>

                @if (Session::has('message'))
                    <div class="mb-6 p-4 rounded-lg bg-green-400/10 border border-green-400/30 text-green-400 flex items-center gap-3 animate-in">
                        <i class="bx bx-check-circle text-xl"></i>
                        <span class="font-medium">{{ Session::get('message') }}</span>
                    </div>
                @endif
                @if (Session::has('error'))
                    <div class="mb-6 p-4 rounded-lg bg-red-400/10 border border-red-400/30 text-red-400 flex items-center gap-3 animate-in">
                        <i class="bx bx-error-circle text-xl"></i>
                        <span class="font-medium">{{ Session::get('error') }}</span>
                    </div>
                @endif

                <div class="overflow-x-auto rounded-xl">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th><i class="bx bx-hash"></i> S/N</th>
                                <th><i class="bx bx-user"></i> Username</th>
                                <th><i class="bx bx-envelope"></i> Email</th>
                                <th><i class="bx bx-wallet"></i> Balance</th>
                                <th><i class="bx bx-shield"></i> Role</th>
                                <th><i class="bx bx-shield"></i> Status</th>
                                <th><i class="bx bx-cog"></i> Actions</th>
                                <th><i class="bx bx-time"></i> Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-400/20 text-yellow-400 text-sm font-bold">{{ $loop->iteration }}</span>
                                    </td>
                                    <td class="font-medium">{{ $user->username }}</td>
                                    <td class="text-sm text-gray-300">{{ $user->email }}</td>
                                    <td>
                                        <span class="text-lg font-bold text-green-400">₦{{ number_format(floatval($user->balance ?? 0), 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-400/10 text-blue-400 border border-blue-400/30">{{ $user->role ?? 'user' }}</span>
                                    </td>
                                    <td>
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-400/10 text-blue-400 border border-blue-400/30">{{ $user->status ?? 'active' }}</span>
                                    </td>
                                    <td>
                                        <div class="flex gap-2 flex-wrap">
                                            <button type="button" class="action-btn btn-approve btn-edit" data-id="{{ $user->id }}" data-username="{{ $user->username }}" data-email="{{ $user->email }}" data-balance="{{ $user->balance ?? 0 }}" data-referral="{{ $user->referral ?? 0 }}" data-recharge="{{ $user->recharge ?? 0 }}" data-withdrawn="{{ $user->withdrawn ?? 0 }}" data-status="{{ $user->status ?? 'active' }}" title="Edit">
                                                <i class="bx bx-edit"></i>
                                                <span>Edit</span>
                                            </button>
                                            
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($user->created_at)->diffForHumans() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-16">
                                        <div class="flex flex-col items-center gap-4">
                                            <div class="text-6xl text-gray-700">
                                                <i class="bx bx-user"></i>
                                            </div>
                                            <div>
                                                <p class="text-gray-400 font-semibold text-lg">No Users Found</p>
                                                <p class="text-gray-600 text-sm mt-2">There are no registered users yet.</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Edit User Modal -->
            <div id="editUserModal" class="fixed inset-0 z-50 hidden items-start sm:items-center justify-center px-4 overflow-y-auto py-8">
                <div class="absolute inset-0 bg-black/70" id="modalOverlay"></div>
                <div class="relative max-w-lg w-full bg-gray-900 rounded-lg p-6 border border-yellow-400/10 max-h-[85vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold">Edit User</h3>
                        <button id="closeModal" class="text-gray-400 hover:text-white">&times;</button>
                    </div>
                    <form method="POST" action="/admin/users/update">
                        @csrf
                        <input type="hidden" name="user_id" id="modal_user_id">
                        <div class="mb-3">
                            <label class="text-sm text-gray-300">Username</label>
                            <div id="modal_username_display" class="w-full mt-1 p-2 rounded bg-black/30 border border-yellow-400/10 text-white"></div>
                            <input type="hidden" name="username" id="modal_username">
                        </div>
                        <div class="mb-3">
                            <label class="text-sm text-gray-300">Email</label>
                            <div id="modal_email_display" class="w-full mt-1 p-2 rounded bg-black/30 border border-yellow-400/10 text-white text-sm"></div>
                            <input type="hidden" name="email" id="modal_email">
                        </div>
                        <div class="mb-3">
                            <label class="text-sm text-gray-300">Balance (₦)</label>
                            <input type="number" step="0.01" name="balance" id="modal_balance" class="w-full mt-1 p-2 rounded bg-black/40 border border-yellow-400/10 text-white" required>
                        </div>
                        <div class="mb-3">
                            <label class="text-sm text-gray-300">Referral Balance (₦)</label>
                            <input type="number" step="0.01" name="referral" id="modal_referral" class="w-full mt-1 p-2 rounded bg-black/40 border border-yellow-400/10 text-white">
                        </div>
                        <div class="mb-3">
                            <label class="text-sm text-gray-300">Recharge Balance (₦)</label>
                            <input type="number" step="0.01" name="recharge" id="modal_recharge" class="w-full mt-1 p-2 rounded bg-black/40 border border-yellow-400/10 text-white">
                        </div>
                        <div class="mb-3">
                            <label class="text-sm text-gray-300">Withdrawn (₦)</label>
                            <input type="number" step="0.01" name="withdrawn" id="modal_withdrawn" class="w-full mt-1 p-2 rounded bg-black/40 border border-yellow-400/10 text-white">
                        </div>
                        <div class="mb-3">
                            <label class="text-sm text-gray-300">Status</label>
                            <select name="status" id="modal_status" class="w-full mt-1 p-2 rounded bg-black/40 border border-yellow-400/10 text-white">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="banned">Banned</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" id="cancelModal" class="action-btn btn-reject">Cancel</button>
                            <button type="submit" class="action-btn btn-approve">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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
    </main>


    <!-- SCRIPTS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true
        });
    </script>

    <script>
        // Edit modal logic: populate fields and toggle visibility
        (function(){
            const modal = document.getElementById('editUserModal');
            const overlay = document.getElementById('modalOverlay');
            const closeBtn = document.getElementById('closeModal');
            const cancelBtn = document.getElementById('cancelModal');

            function openModal() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-id');
                    const username = btn.getAttribute('data-username');
                    const email = btn.getAttribute('data-email');
                    const balance = btn.getAttribute('data-balance') || 0;
                    const referral = btn.getAttribute('data-referral') || 0;
                    const recharge = btn.getAttribute('data-recharge') || 0;
                    const withdrawn = btn.getAttribute('data-withdrawn') || 0;
                    const status = btn.getAttribute('data-status') || 'active';

                    document.getElementById('modal_user_id').value = id;
                    document.getElementById('modal_username').value = username;
                    document.getElementById('modal_email').value = email;
                    document.getElementById('modal_balance').value = parseFloat(balance);
                    document.getElementById('modal_referral').value = parseFloat(referral);
                    document.getElementById('modal_recharge').value = parseFloat(recharge);
                    document.getElementById('modal_withdrawn').value = parseFloat(withdrawn);
                    document.getElementById('modal_status').value = status;

                    const usernameDisplay = document.getElementById('modal_username_display');
                    const emailDisplay = document.getElementById('modal_email_display');
                    if (usernameDisplay) usernameDisplay.textContent = username;
                    if (emailDisplay) emailDisplay.textContent = email;

                    openModal();
                });
            });

            if (overlay) overlay.addEventListener('click', closeModal);
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        })();
    </script>



</body>

</html>
