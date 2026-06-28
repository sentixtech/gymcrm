<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymCRM Portal - Sentix Gym</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS 4 Browser Script (Playground CDN) -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F8FAFC;
        }
        .primary-color {
            color: #2563EB;
        }
        .primary-bg {
            background-color: #2563EB;
        }
        .secondary-bg {
            background-color: #0F172A;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F9;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
    </style>
</head>
<body class="text-slate-800 flex min-h-screen overflow-hidden">

    <!-- Sidebar Layout -->
    <aside class="w-64 secondary-bg text-slate-300 flex flex-col justify-between shrink-0 h-screen hidden md:flex">
        <div>
            <!-- Brand Logo -->
            <div class="p-6 border-b border-slate-800 flex items-center gap-3">
                <span class="primary-bg text-white px-3 py-1.5 rounded-xl font-black text-lg">S</span>
                <span class="text-white font-extrabold tracking-wider">GYM<span class="primary-color">CRM</span></span>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 flex flex-col gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-semibold {{ Route::is('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25' : '' }}">
                    <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
                </a>

                @if(Auth::user()->hasAnyRole(['Super Admin', 'Admin', 'Manager', 'Receptionist']))
                    <a href="{{ route('admin.members') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-semibold {{ Route::is('admin.members') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25' : '' }}">
                        <i class="fa-solid fa-users w-5"></i> Members
                    </a>

                    <a href="{{ route('admin.invoices') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-semibold {{ Route::is('admin.invoices') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25' : '' }}">
                        <i class="fa-solid fa-file-invoice-dollar w-5"></i> Billing & Invoices
                    </a>
                @endif

                <a href="{{ route('admin.attendances') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-semibold {{ Route::is('admin.attendances') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25' : '' }}">
                    <i class="fa-solid fa-circle-check w-5"></i> Attendance Log
                </a>

                @if(Auth::user()->hasAnyRole(['Super Admin', 'Admin']))
                    <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-semibold {{ Route::is('admin.settings') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25' : '' }}">
                        <i class="fa-solid fa-sliders w-5"></i> Settings & CMS
                    </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Footer Profile -->
        <div class="p-4 border-t border-slate-800 flex flex-col gap-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-10 h-10 bg-slate-700 text-white rounded-full flex items-center justify-center font-bold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h5 class="text-sm font-bold text-white leading-tight">{{ Auth::user()->name }}</h5>
                    <span class="text-xs text-slate-500 uppercase font-semibold">{{ Auth::user()->roles->first()->name ?? 'Member' }}</span>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl border border-slate-800 hover:bg-red-600/10 hover:border-red-500/20 text-red-500 hover:text-red-400 font-bold transition-all text-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Log Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col h-screen overflow-hidden">
        <!-- Top Navbar -->
        <header class="h-20 bg-white border-b border-slate-100 px-6 md:px-8 flex items-center justify-between shrink-0">
            <!-- Search bar -->
            <div class="relative w-64 max-w-xs hidden sm:block">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" placeholder="Global Search..." class="w-full bg-slate-50 border border-slate-200 pl-9 pr-4 py-2 rounded-xl focus:border-blue-500 outline-none text-sm text-slate-700 transition-colors" />
            </div>
            
            <!-- Mobile Menu Toggle Trigger -->
            <button class="md:hidden text-slate-500 text-xl"><i class="fa-solid fa-bars"></i></button>

            <!-- Actions panel -->
            <div class="flex items-center gap-4">
                <!-- Notifications -->
                <button class="w-10 h-10 bg-slate-50 hover:bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 relative transition-colors">
                    <i class="fa-regular fa-bell text-lg"></i>
                    <span class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                <!-- Theme Toggle -->
                <button class="w-10 h-10 bg-slate-50 hover:bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 transition-colors">
                    <i class="fa-regular fa-moon text-lg"></i>
                </button>
                
                <hr class="h-6 border-l border-slate-200 hidden sm:block" />

                <!-- Profile -->
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <span class="text-xs font-bold text-slate-400 block uppercase leading-none">{{ Auth::user()->roles->first()->name ?? 'Member' }}</span>
                        <span class="text-sm font-bold text-slate-800 leading-tight">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Main Section Scroll Wrapper -->
        <main class="flex-grow overflow-y-auto p-6 md:p-8">
            @yield('content')
        </main>
    </div>

    <!-- Alert triggers -->
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Done!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#2563EB'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: 'Error!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        </script>
    @endif

</body>
</html>
