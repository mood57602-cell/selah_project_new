<!-- Modern Sidebar - Fully Responsive Fix -->
<aside id="mainSidebar" class="main-sidebar fixed top-0 right-0 h-full w-72 bg-white dark:bg-secondary-800 shadow-2xl z-[1000] transition-all duration-300 ease-in-out overflow-y-auto overflow-x-hidden">
    
    <!-- Mobile Close Button -->
    <button id="sidebarCloseBtn" class="absolute top-4 left-4 w-10 h-10 rounded-full bg-secondary-100 dark:bg-secondary-700 flex items-center justify-center text-secondary-600 dark:text-secondary-400 hover:bg-rose-500 hover:text-white transition-all lg:hidden z-50">
        <i class="fas fa-times text-lg"></i>
    </button>

    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center gap-3 py-6 border-b border-secondary-200 dark:border-secondary-700">
        @php
            $logoPath = public_path('images/logo.png');
            $logoExists = file_exists($logoPath);
        @endphp
        @if($logoExists)
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="w-32 h-32 object-contain">
        @else
            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white font-bold text-3xl shadow-lg">
                <i class="fas fa-store"></i>
            </div>
        @endif
    </a>

    <!-- User Panel -->
    @auth
    <div class="p-4 flex items-center gap-3 border-b border-secondary-200 dark:border-secondary-700 bg-gradient-to-r from-primary-50 to-primary-100 dark:from-primary-900/20 dark:to-primary-800/10">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white font-bold text-xl shadow-md flex-shrink-0">
            {{ substr(Auth::user()->full_name ?? Auth::user()->name ?? 'U', 0, 1) }}
        </div>
        <div class="flex-1 min-w-0">
            <div class="font-bold text-secondary-800 dark:text-white truncate">{{ Auth::user()->full_name ?? Auth::user()->name }}</div>
            <div class="text-sm text-secondary-500 dark:text-secondary-400 truncate">
                @switch(Auth::user()->role ?? '')
                    @case('مدير') <i class="fas fa-crown fa-xs ml-1 text-amber-500"></i> مدير النظام @break
                    @case('دعم') <i class="fas fa-headset fa-xs ml-1 text-primary-500"></i> فريق الدعم @break
                    @default <i class="fas fa-user fa-xs ml-1"></i> {{ Auth::user()->role ?? 'مستخدم' }}
                @endswitch
            </div>
        </div>
    </div>
    @endauth

    <!-- Navigation -->
    <nav class="flex-1 py-4 px-3">
        <ul class="space-y-1">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">لوحة التحكم</span>
                </a>
            </li>

            <!-- Promotions -->
            <li>
                <a href="{{ route('admin.promotions.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group {{ request()->routeIs('admin.promotions.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' : '' }}">
                    <i class="fas fa-percent w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">الترويج</span>
                </a>
            </li>

            <!-- Support Teams -->
            @can('view_support_teams')
            <li>
                <a href="{{ route('admin.support-teams.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group {{ request()->routeIs('admin.support-teams.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' : '' }}">
                    <i class="fas fa-headset w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">فريق الدعم</span>
                </a>
            </li>
            @endcan

            <!-- Phone Verifications -->
            @can('view_phone_verifications')
            <li>
                <a href="{{ route('admin.phone-verifications.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group {{ request()->routeIs('admin.phone-verifications.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' : '' }}">
                    <i class="fas fa-phone w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">تحقق الهاتف</span>
                </a>
            </li>
            @endcan

            <!-- Device Verification -->
            @can('view_device_verifications')
            <li>
                <a href="{{ route('admin.device-verification-attempts.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group {{ request()->routeIs('admin.device-verification-attempts.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' : '' }}">
                    <i class="fas fa-mobile-alt w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">تحقق الأجهزة</span>
                </a>
            </li>
            @endcan

            <!-- Merchant Approvals -->
            @can('view_order_merchant_approvals')
            <li>
                <a href="{{ route('admin.order-merchant-approvals.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group {{ request()->routeIs('admin.order-merchant-approvals.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' : '' }}">
                    <i class="fas fa-user-check w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">موافقات التجار</span>
                </a>
            </li>
            @endcan

            <!-- Users Dropdown -->
            @can('view_users')
            <li class="has-submenu">
                <button class="submenu-toggle flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group">
                    <i class="fas fa-users w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">المستخدمين</span>
                    <i class="fas fa-chevron-down text-xs transition-transform duration-200 submenu-icon"></i>
                </button>
                <ul class="submenu space-y-1 mt-1 mr-6 hidden">
                    <li><a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-list w-4"></i><span class="flex-1 text-right">جميع المستخدمين</span></a></li>
                    @can('create_users')
                    <li><a href="{{ route('admin.users.create') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-plus-circle w-4"></i><span class="text-right">إضافة مستخدم</span></a></li>
                    @endcan
                    <li><a href="{{ route('admin.users.index', ['registration_status' => 'قيد_المراجعة']) }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-clock w-4"></i><span class="flex-1 text-right">طلبات التسجيل</span></a></li>
                    <li><a href="{{ route('admin.users.index', ['role' => 'مالك_محل']) }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-store w-4"></i><span class="text-right">أصحاب المحلات</span></a></li>
                </ul>
            </li>
            @endcan

            <!-- Stores Dropdown -->
            @can('view_stores')
            <li class="has-submenu">
                <button class="submenu-toggle flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group">
                    <i class="fas fa-store-alt w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">المحلات</span>
                    <i class="fas fa-chevron-down text-xs transition-transform duration-200 submenu-icon"></i>
                </button>
                <ul class="submenu space-y-1 mt-1 mr-6 hidden">
                    <li><a href="{{ route('admin.stores.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-list w-4"></i><span class="flex-1 text-right">جميع المحلات</span></a></li>
                    @can('create_stores')
                    <li><a href="{{ route('admin.stores.create') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-plus-circle w-4"></i><span class="text-right">إضافة محل</span></a></li>
                    @endcan
                    <li><a href="{{ route('admin.stores.index', ['store_type' => 'تاجر']) }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-truck w-4"></i><span class="text-right">التجار</span></a></li>
                    <li><a href="{{ route('admin.stores.index', ['store_type' => 'بقالة']) }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-shopping-basket w-4"></i><span class="text-right">البقالات</span></a></li>
                    <li><a href="{{ route('admin.stores.index', ['is_approved' => '0']) }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-clock w-4"></i><span class="flex-1 text-right">في انتظار الموافقة</span></a></li>
                </ul>
            </li>
            @endcan

            <!-- Products Dropdown -->
            @can('view_products')
            <li class="has-submenu">
                <button class="submenu-toggle flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group">
                    <i class="fas fa-cube w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">المنتجات</span>
                    <i class="fas fa-chevron-down text-xs transition-transform duration-200 submenu-icon"></i>
                </button>
                <ul class="submenu space-y-1 mt-1 mr-6 hidden">
                    <li><a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-list w-4"></i><span class="flex-1 text-right">جميع المنتجات</span></a></li>
                    @can('create_products')
                    <li><a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-plus-circle w-4"></i><span class="text-right">إضافة منتج</span></a></li>
                    @endcan
                    <li><a href="{{ route('admin.products.index', ['is_available' => '0']) }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-times-circle w-4"></i><span class="text-right">غير متوفرة</span></a></li>
                </ul>
            </li>
            @endcan

            <!-- Orders Dropdown -->
            @can('view_orders')
            <li class="has-submenu">
                <button class="submenu-toggle flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group">
                    <i class="fas fa-shopping-cart w-5 transition-transform group-hover:scale-110"></i>
                    <span class="flex-1 text-right">الطلبات</span>
                    <i class="fas fa-chevron-down text-xs transition-transform duration-200 submenu-icon"></i>
                </button>
                <ul class="submenu space-y-1 mt-1 mr-6 hidden">
                    <li><a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-list w-4"></i><span class="flex-1 text-right">جميع الطلبات</span></a></li>
                    <li><a href="{{ route('admin.orders.create') }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-plus-circle w-4"></i><span class="text-right">طلب جديد</span></a></li>
                    <li><a href="{{ route('admin.orders.index', ['status' => 'قيد_الانتظار']) }}" class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg text-secondary-600 dark:text-secondary-400 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all"><i class="fas fa-clock w-4"></i><span class="flex-1 text-right">قيد الانتظار</span></a></li>
                </ul>
            </li>
            @endcan

            <!-- Invoices -->
            @can('view_invoices')
            <li><a href="{{ route('admin.invoices.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-file-invoice w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">الفواتير</span></a></li>
            @endcan

            <!-- Payment Methods -->
            @can('view_payment_methods')
            <li><a href="{{ route('admin.payment-methods.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-credit-card w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">طرق الدفع</span></a></li>
            @endcan

            <!-- Areas -->
            <li><a href="{{ route('admin.areas.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-map-marker-alt w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">المناطق</span></a></li>

            <!-- Deliveries -->
            @can('view_deliveries')
            <li><a href="{{ route('admin.deliveries.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-truck w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">التوصيل</span></a></li>
            @endcan

            <!-- Delivery Fee Rules -->
            <li><a href="{{ route('admin.delivery-fee-rules.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-dollar-sign w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">قواعد التوصيل</span></a></li>

            <!-- Reports -->
            @can('view_reports')
            <li><a href="{{ route('admin.reports.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-chart-bar w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">التقارير</span></a></li>
            @endcan

            <!-- Required Documents -->
            <li><a href="{{ route('admin.required-documents.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-file-alt w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">المستندات</span></a></li>

            <!-- Settings -->
            @can('manage_settings')
            <li><a href="{{ route('admin.settings.index') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 transition-all duration-200 group"><i class="fas fa-cogs w-5 transition-transform group-hover:scale-110"></i><span class="flex-1 text-right">الإعدادات</span></a></li>
            @endcan
        </ul>
    </nav>

    <!-- Logout Button -->
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 mt-auto">
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-3 px-4 py-2.5 text-danger-600 hover:bg-danger-50 dark:hover:bg-danger-900/20 rounded-xl transition-all duration-200 group">
            <i class="fas fa-sign-out-alt w-5 transition-transform group-hover:scale-110"></i>
            <span class="text-right">تسجيل الخروج</span>
        </a>
    </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ======================================
    // DOM Elements
    // ======================================
    const sidebar = document.getElementById('mainSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
    
    // ======================================
    // Helper Functions
    // ======================================
    function openSidebar() {
        if (!sidebar) return;
        sidebar.classList.add('open');
        if (sidebarOverlay) sidebarOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('open');
        if (sidebarOverlay) sidebarOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    function toggleSidebar() {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    }
    
    // ======================================
    // Event Listeners
    // ======================================
    // Sidebar Toggle Button (from navbar)
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            toggleSidebar();
        });
    }
    
    // Close button inside sidebar
    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeSidebar();
        });
    }
    
    // Overlay click
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            closeSidebar();
        });
    }
    
    // ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSidebar();
        }
    });
    
    // Close on window resize (if desktop, ensure sidebar is visible)
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth >= 1024) {
                // On desktop, sidebar should be visible via CSS, but ensure overlay is hidden
                if (sidebarOverlay) sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                // On mobile, close sidebar on resize to avoid layout issues
                closeSidebar();
            }
        }, 250);
    });
    
    // ======================================
    // Submenu Toggle
    // ======================================
    const submenuToggles = document.querySelectorAll('.submenu-toggle');
    
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const parent = this.closest('.has-submenu');
            const submenu = parent.querySelector('.submenu');
            const icon = this.querySelector('.submenu-icon');
            
            // Close other open submenus
            document.querySelectorAll('.has-submenu').forEach(item => {
                if (item !== parent && item.classList.contains('open')) {
                    const otherSubmenu = item.querySelector('.submenu');
                    const otherIcon = item.querySelector('.submenu-icon');
                    if (otherSubmenu) otherSubmenu.classList.add('hidden');
                    if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
                    item.classList.remove('open');
                }
            });
            
            // Toggle current submenu
            if (submenu.classList.contains('hidden')) {
                submenu.classList.remove('hidden');
                if (icon) icon.style.transform = 'rotate(-180deg)';
                parent.classList.add('open');
            } else {
                submenu.classList.add('hidden');
                if (icon) icon.style.transform = 'rotate(0deg)';
                parent.classList.remove('open');
            }
        });
    });
    
    // Keep submenu open when active route
    document.querySelectorAll('.has-submenu').forEach(item => {
        const submenu = item.querySelector('.submenu');
        const icon = item.querySelector('.submenu-icon');
        if (submenu) {
            // Check if any link in submenu is active
            const hasActive = Array.from(submenu.querySelectorAll('a')).some(link => 
                link.getAttribute('href') === window.location.pathname || 
                link.classList.contains('active')
            );
            if (hasActive) {
                submenu.classList.remove('hidden');
                if (icon) icon.style.transform = 'rotate(-180deg)';
                item.classList.add('open');
            }
        }
    });
});
</script>