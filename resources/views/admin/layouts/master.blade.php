<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'لوحة التحكم') - {{ config('app.name') }}</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'tajawal': ['Tajawal', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                        success: { 50: '#ecfdf5', 500: '#10b981', 600: '#059669' },
                        danger: { 50: '#fef2f2', 500: '#ef4444', 600: '#dc2626' },
                        warning: { 50: '#fffbeb', 500: '#f59e0b', 600: '#d97706' },
                        info: { 50: '#eff6ff', 500: '#3b82f6', 600: '#2563eb' },
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.3s ease-out',
                        'fade-in-up': 'fadeInUp 0.5s ease-out',
                        'slide-in': 'slideIn 0.3s ease-out',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        fadeInUp: { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        slideIn: { '0%': { transform: 'translateX(20px)', opacity: '0' }, '100%': { transform: 'translateX(0)', opacity: '1' } },
                    },
                },
            },
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    @stack('styles')
    
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { @apply bg-secondary-100 dark:bg-secondary-800 rounded; }
        ::-webkit-scrollbar-thumb { @apply bg-secondary-400 dark:bg-secondary-600 rounded; }
        ::-webkit-scrollbar-thumb:hover { @apply bg-secondary-500 dark:bg-secondary-500; }
        
        /* Loading spinner */
        .spinner { width: 40px; height: 40px; border: 3px solid #e2e8f0; border-top-color: #6366f1; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        /* Print styles */
        @media print {
            .no-print, .main-sidebar, .main-header, .main-footer { display: none !important; }
            .content-wrapper { margin: 0 !important; padding: 0 !important; }
        }
        
        /* Fix for sidebar and content layout */
        .wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }
        
        .content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-right 0.3s ease-in-out;
        }
        
        /* Desktop: sidebar visible, content shifted */
        @media (min-width: 1024px) {
            .main-sidebar {
                transform: translateX(0) !important;
                width: 280px;
            }
            .content-area {
                margin-right: 280px;
            }
        }
        
        /* Mobile/Tablet: sidebar hidden by default, no margin on content */
        @media (max-width: 1023px) {
            .main-sidebar {
                transform: translateX(100%) !important;
                width: 280px;
            }
            .main-sidebar.open {
                transform: translateX(0) !important;
            }
            .content-area {
                margin-right: 0 !important;
            }
        }
        
        /* Sidebar overlay */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease-in-out;
        }
        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body class="font-tajawal bg-secondary-50 dark:bg-secondary-900 antialiased">
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] flex items-center justify-center hidden">
        <div class="bg-white dark:bg-secondary-800 rounded-2xl p-8 shadow-2xl flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-secondary-600 dark:text-secondary-400">جاري التحميل...</p>
        </div>
    </div>

    <!-- Sidebar Overlay (for mobile) -->
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Main Wrapper -->
    <div class="wrapper">
        <!-- Sidebar -->
        @include('admin.layouts.sidebar')

        <!-- Main Content Area -->
        <div class="content-area">
            <!-- Navbar -->
            @include('admin.layouts.navbar')

            <!-- Page Header -->
            <div class="page-header bg-white dark:bg-secondary-800 border-b border-secondary-200 dark:border-secondary-700 sticky top-0 z-20 shadow-sm">
                <div class="px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-secondary-800 dark:text-white">
                                @hasSection('page-title')
                                    @yield('page-title')
                                @else
                                    @yield('title')
                                @endif
                            </h1>
                            <nav class="flex mt-2" aria-label="Breadcrumb">
                                <ol class="flex flex-wrap items-center gap-1 text-sm text-secondary-500 dark:text-secondary-400">
                                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600"><i class="fas fa-home ml-1"></i>الرئيسية</a></li>
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            @yield('page-actions')
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Wrapper -->
            <main class="content-wrapper flex-1 px-4 sm:px-6 lg:px-8 py-6">
                <!-- Alerts Container -->
                <div class="alert-container space-y-3 mb-6">
                    @if(session('success'))
                        <div class="alert-success bg-success-50 dark:bg-success-900/20 border-r-4 border-success-500 text-success-700 dark:text-success-300 p-4 rounded-xl flex items-center justify-between animate-fade-in">
                            <div class="flex items-center gap-3"><i class="fas fa-check-circle text-success-500 text-lg"></i><span>{{ session('success') }}</span></div>
                            <button type="button" class="text-success-500 hover:text-success-700 alert-dismiss"><i class="fas fa-times"></i></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert-error bg-danger-50 dark:bg-danger-900/20 border-r-4 border-danger-500 text-danger-700 dark:text-danger-300 p-4 rounded-xl flex items-center justify-between animate-fade-in">
                            <div class="flex items-center gap-3"><i class="fas fa-exclamation-circle text-danger-500 text-lg"></i><span>{{ session('error') }}</span></div>
                            <button type="button" class="text-danger-500 hover:text-danger-700 alert-dismiss"><i class="fas fa-times"></i></button>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert-errors bg-danger-50 dark:bg-danger-900/20 border-r-4 border-danger-500 text-danger-700 dark:text-danger-300 p-4 rounded-xl animate-fade-in">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-exclamation-circle text-danger-500 text-lg mt-0.5"></i>
                                <div class="flex-1"><strong class="block mb-2">يوجد {{ $errors->count() }} خطأ في النموذج:</strong>
                                    <ul class="list-disc list-inside space-y-1 text-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                                </div>
                                <button type="button" class="text-danger-500 hover:text-danger-700 alert-dismiss"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Page Content -->
                <div class="page-content animate-fade-in-up">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            @include('admin.layouts.footer')
        </div>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="hidden">@csrf</form>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/ar.js"></script>
    
    <script src="{{ asset('js/admin.js') }}"></script>

    <script>
        // Initialize AOS
        AOS.init({ once: true, duration: 600, easing: 'ease-in-out' });

        // Dark Mode
        if (localStorage.getItem('darkMode') === 'true') document.documentElement.classList.add('dark');
        
        // Alert Dismiss
        document.querySelectorAll('.alert-dismiss').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.alert-success, .alert-error, .alert-errors')?.classList.add('opacity-0', 'transition-opacity');
                setTimeout(() => this.closest('.alert-success, .alert-error, .alert-errors')?.remove(), 300);
            });
        });
        
        setTimeout(() => {
            document.querySelectorAll('.alert-success, .alert-error').forEach(alert => {
                alert.classList.add('opacity-0', 'transition-opacity');
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
        
        window.showLoading = () => document.getElementById('loadingOverlay')?.classList.remove('hidden');
        window.hideLoading = () => document.getElementById('loadingOverlay')?.classList.add('hidden');
        
        window.showNotification = (message, type = 'success') => {
            const colors = { success: 'bg-success-500', error: 'bg-danger-500', warning: 'bg-warning-500', info: 'bg-info-500' };
            const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
            const notification = document.createElement('div');
            notification.className = `fixed bottom-4 right-4 z-50 ${colors[type]} text-white px-5 py-3 rounded-xl shadow-lg transform transition-all duration-300 translate-x-full flex items-center gap-3`;
            notification.innerHTML = `<i class="fas ${icons[type]}"></i><span>${message}</span>`;
            document.body.appendChild(notification);
            setTimeout(() => notification.classList.remove('translate-x-full'), 10);
            setTimeout(() => { notification.classList.add('translate-x-full'); setTimeout(() => notification.remove(), 300); }, 4000);
        };
        
        window.confirmDialog = (title, text, confirmText = 'نعم', cancelText = 'إلغاء') => {
            return Swal.fire({ title, text, icon: 'question', showCancelButton: true, confirmButtonText: confirmText, cancelButtonText: cancelText, confirmButtonColor: '#6366f1', background: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff', color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a' });
        };
    </script>

    @stack('scripts')
</body>
</html>