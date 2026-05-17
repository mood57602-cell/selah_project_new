<!-- Modern Navbar - Fully Responsive -->
<nav class="main-header bg-white dark:bg-secondary-800 shadow-md border-b border-secondary-200 dark:border-secondary-700 sticky top-0 z-30">
    <div class="px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center justify-between">
            <!-- Left Side -->
            <div class="flex items-center gap-2">
                <!-- Sidebar Toggle Button -->
                <button class="header-btn w-10 h-10 rounded-xl flex items-center justify-center text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 dark:hover:bg-secondary-700 hover:text-primary-600 transition-all duration-200" id="sidebarToggle" data-tooltip="القائمة الجانبية">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                
                <!-- Refresh Button -->
                <button class="hidden md:flex header-btn w-10 h-10 rounded-xl items-center justify-center text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 dark:hover:bg-secondary-700 hover:text-primary-600 transition-all duration-200" id="refreshPage" data-tooltip="تحديث الصفحة">
                    <i class="fas fa-sync-alt text-lg"></i>
                </button>
                
                <!-- Home Button -->
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:flex header-btn w-10 h-10 rounded-xl items-center justify-center text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 dark:hover:bg-secondary-700 hover:text-primary-600 transition-all duration-200" data-tooltip="الرئيسية">
                    <i class="fas fa-home text-lg"></i>
                </a>
            </div>

            <!-- Center - Search (Desktop) -->
            <div class="hidden lg:flex flex-1 max-w-md mx-4">
                <div class="relative w-full">
                    <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm"></i>
                    <input type="text" id="globalSearch" placeholder="بحث سريع..." class="w-full pr-10 pl-4 py-2 bg-secondary-50 dark:bg-secondary-700 border border-secondary-200 dark:border-secondary-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-secondary-800 dark:text-white text-sm transition-all">
                    <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-secondary-800 rounded-xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden max-h-80 overflow-y-auto"></div>
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-2">
                <!-- Search Toggle (Mobile) -->
                <button class="lg:hidden header-btn w-10 h-10 rounded-xl flex items-center justify-center text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 dark:hover:bg-secondary-700 hover:text-primary-600 transition-all duration-200" id="mobileSearchToggle" data-tooltip="بحث">
                    <i class="fas fa-search text-lg"></i>
                </button>

                <!-- Dark Mode Toggle -->
                <button class="header-btn w-10 h-10 rounded-xl flex items-center justify-center text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 dark:hover:bg-secondary-700 hover:text-primary-600 transition-all duration-200" id="darkModeToggle" data-tooltip="الوضع الليلي">
                    <i class="fas fa-moon text-lg dark:hidden"></i>
                    <i class="fas fa-sun text-lg hidden dark:inline-block text-warning-500"></i>
                </button>

                <!-- Notifications Dropdown -->
                <div class="relative">
                    <button class="header-btn w-10 h-10 rounded-xl flex items-center justify-center text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 dark:hover:bg-secondary-700 hover:text-primary-600 transition-all duration-200 relative" id="notificationsToggle" data-tooltip="الإشعارات">
                        <i class="far fa-bell text-lg"></i>
                        <span class="absolute -top-1 -right-1 bg-danger-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden" id="notificationBadge">0</span>
                    </button>
                    
                    <!-- Notifications Dropdown Menu -->
                    <div class="absolute left-0 mt-2 w-80 sm:w-96 bg-white dark:bg-secondary-800 rounded-2xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden transform origin-top-right transition-all duration-200" id="notificationsMenu">
                        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
                            <h3 class="font-bold text-secondary-800 dark:text-white">الإشعارات</h3>
                            <div class="flex gap-2">
                                <button id="markAllReadBtn" class="text-xs text-primary-600 hover:text-primary-700 transition-colors" title="تحديد الكل كمقروء">
                                    <i class="fas fa-check-double"></i>
                                </button>
                                <button id="refreshNotifications" class="text-xs text-secondary-500 hover:text-secondary-600 transition-colors" title="تحديث">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div id="notificationsList" class="max-h-96 overflow-y-auto divide-y divide-secondary-100 dark:divide-secondary-700">
                            <div class="text-center text-secondary-500 py-8">
                                <i class="fas fa-spinner fa-spin text-2xl"></i>
                                <p class="mt-2">جاري تحميل الإشعارات...</p>
                            </div>
                        </div>
                        <div class="p-3 border-t border-secondary-200 dark:border-secondary-700 text-center">
                            <a href="#" id="viewAllNotifications" class="text-sm text-primary-600 hover:text-primary-700 transition-colors">عرض جميع الإشعارات</a>
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="relative">
                    <button class="flex items-center gap-2 focus:outline-none group" id="userMenuToggle">
                        @auth
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white font-bold text-lg shadow-md transition-transform group-hover:scale-105">
                                {{ substr(Auth::user()->full_name ?? Auth::user()->name ?? 'U', 0, 1) }}
                            </div>
                            <div class="hidden sm:block text-right">
                                <div class="text-sm font-semibold text-secondary-800 dark:text-white">{{ Auth::user()->full_name ?? Auth::user()->name }}</div>
                                <div class="text-xs text-secondary-500 dark:text-secondary-400">
                                    @switch(Auth::user()->role ?? '')
                                        @case('مدير') مدير النظام @break
                                        @case('دعم') فريق الدعم @break
                                        @default {{ Auth::user()->role ?? 'مستخدم' }}
                                    @endswitch
                                </div>
                            </div>
                            <i class="fas fa-chevron-down text-xs text-secondary-400 transition-transform duration-200 hidden sm:block group-data-[open=true]:rotate-180"></i>
                        @endauth
                    </button>
                    
                    <!-- User Dropdown Menu -->
                    <div class="absolute left-0 mt-2 w-72 bg-white dark:bg-secondary-800 rounded-2xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden transform origin-top-right transition-all duration-200" id="userMenu">
                        <!-- User Info -->
                        <div class="p-4 text-center bg-gradient-to-r from-primary-50 to-primary-100 dark:from-primary-900/30 dark:to-primary-800/20 rounded-t-2xl">
                            @auth
                                <div class="w-20 h-20 mx-auto bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center text-white font-bold text-3xl border-4 border-white dark:border-secondary-700 shadow-lg mb-3">
                                    {{ substr(Auth::user()->full_name ?? Auth::user()->name ?? 'U', 0, 1) }}
                                </div>
                                <div class="font-bold text-secondary-800 dark:text-white">{{ Auth::user()->full_name ?? Auth::user()->name }}</div>
                                <div class="text-sm text-secondary-500 dark:text-secondary-400 mt-1">{{ Auth::user()->email ?? Auth::user()->phone }}</div>
                                <div class="mt-2">
                                    @switch(Auth::user()->role ?? '')
                                        @case('مدير')
                                            <span class="inline-block px-3 py-1 bg-primary-500 text-white text-xs rounded-full">مدير النظام</span>
                                            @break
                                        @case('دعم')
                                            <span class="inline-block px-3 py-1 bg-info-500 text-white text-xs rounded-full">فريق الدعم</span>
                                            @break
                                        @default
                                            <span class="inline-block px-3 py-1 bg-secondary-500 text-white text-xs rounded-full">{{ Auth::user()->role ?? 'مستخدم' }}</span>
                                    @endswitch
                                </div>
                            @endauth
                        </div>
                        
                        <div class="border-t border-secondary-200 dark:border-secondary-700"></div>
                        
                        <!-- Menu Items -->
                        <div class="p-2">
                            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-all duration-200">
                                <i class="fas fa-user-circle text-secondary-400 w-5"></i>
                                <span>الملف الشخصي</span>
                            </a>
                            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-all duration-200">
                                <i class="fas fa-cog text-secondary-400 w-5"></i>
                                <span>الإعدادات</span>
                            </a>
                            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-secondary-700 dark:text-secondary-300 hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-all duration-200">
                                <i class="fas fa-history text-secondary-400 w-5"></i>
                                <span>سجل النشاطات</span>
                            </a>
                        </div>
                        
                        <div class="border-t border-secondary-200 dark:border-secondary-700"></div>
                        
                        <!-- System Status -->
                        <div class="p-4 bg-secondary-50 dark:bg-secondary-700/30">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-secondary-500">حالة النظام:</span>
                                <span class="text-xs text-success-600 dark:text-success-400 flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-success-500 animate-pulse"></span>
                                    متصل
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-secondary-500">آخر تحديث:</span>
                                <span class="text-xs text-secondary-600 dark:text-secondary-400">{{ now()->format('H:i') }}</span>
                            </div>
                        </div>
                        
                        <div class="border-t border-secondary-200 dark:border-secondary-700"></div>
                        
                        <!-- Logout -->
                        <div class="p-2">
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-3 px-4 py-3 rounded-xl text-danger-600 hover:bg-danger-50 dark:hover:bg-danger-900/20 transition-all duration-200">
                                <i class="fas fa-sign-out-alt w-5"></i>
                                <span>تسجيل الخروج</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Search Overlay -->
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[1000] hidden items-start justify-center pt-20 px-4" id="mobileSearchOverlay">
    <div class="w-full max-w-lg">
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
                <h3 class="font-bold text-secondary-800 dark:text-white">بحث سريع</h3>
                <button id="closeMobileSearch" class="text-secondary-400 hover:text-secondary-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-4">
                <div class="relative">
                    <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                    <input type="text" id="mobileGlobalSearch" placeholder="ابحث عن المستخدمين، المحلات، الطلبات..." class="w-full pr-10 pl-4 py-3 bg-secondary-50 dark:bg-secondary-700 border border-secondary-200 dark:border-secondary-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 text-secondary-800 dark:text-white">
                </div>
                <div id="mobileSearchResults" class="mt-4 max-h-80 overflow-y-auto space-y-2"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ======================================
    // Tooltips
    // ======================================
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(el => {
        el.addEventListener('mouseenter', function(e) {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute bg-secondary-800 text-white text-xs px-2 py-1 rounded shadow-lg z-50 whitespace-nowrap';
            tooltip.textContent = this.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            const rect = this.getBoundingClientRect();
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            this.addEventListener('mouseleave', () => tooltip.remove(), { once: true });
        });
    });
    
    // ======================================
    // Dark Mode Toggle
    // ======================================
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('darkMode', 'false');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('darkMode', 'true');
            }
        });
    }
    
    // ======================================
    // Refresh Page
    // ======================================
    const refreshBtn = document.getElementById('refreshPage');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            icon.classList.add('fa-spin');
            setTimeout(() => location.reload(), 500);
        });
    }
    
    // ======================================
    // Advanced Notifications System
    // ======================================
    const notificationsToggle = document.getElementById('notificationsToggle');
    const notificationsMenu = document.getElementById('notificationsMenu');
    const userMenuToggle = document.getElementById('userMenuToggle');
    const userMenu = document.getElementById('userMenu');
    
    let notificationsPage = 1;
    let isLoadingNotifications = false;
    let hasMoreNotifications = true;
    
    function loadNotifications(reset = false) {
        if (reset) {
            notificationsPage = 1;
            hasMoreNotifications = true;
            const listEl = document.getElementById('notificationsList');
            if (listEl) {
                listEl.innerHTML = '<div class="text-center text-secondary-500 py-8"><i class="fas fa-spinner fa-spin text-2xl"></i><p class="mt-2">جاري التحميل...</p></div>';
            }
        }
        
        if (isLoadingNotifications || !hasMoreNotifications) return;
        
        isLoadingNotifications = true;
        
        fetch(`{{ route("admin.notifications.index") }}?page=${notificationsPage}&per_page=10`)
            .then(res => res.json())
            .then(data => {
                const badge = document.getElementById('notificationBadge');
                const list = document.getElementById('notificationsList');
                
                if (!list) return;
                
                // تحديث العدد
                if (data.unread_count > 0) {
                    if (badge) {
                        badge.textContent = data.unread_count;
                        badge.classList.remove('hidden');
                    }
                } else {
                    if (badge) badge.classList.add('hidden');
                }
                
                if (reset) {
                    list.innerHTML = '';
                }
                
                if (data.notifications.data.length === 0 && reset) {
                    list.innerHTML = `
                        <div class="text-center text-secondary-500 py-8">
                            <i class="far fa-bell-slash fa-3x mb-3 block opacity-50"></i>
                            <span>لا توجد إشعارات</span>
                        </div>
                    `;
                } else {
                    data.notifications.data.forEach(notif => {
                        const isReadClass = notif.is_read ? 'opacity-70' : 'bg-primary-50 dark:bg-primary-900/20';
                        const readBadge = !notif.is_read ? '<span class="absolute top-3 right-3 w-2 h-2 bg-primary-500 rounded-full"></span>' : '';
                        
                        let bgColor = '';
                        if (notif.icon_color?.includes('primary')) bgColor = 'bg-primary-100 dark:bg-primary-900/30';
                        else if (notif.icon_color?.includes('emerald')) bgColor = 'bg-emerald-100 dark:bg-emerald-900/30';
                        else if (notif.icon_color?.includes('rose')) bgColor = 'bg-rose-100 dark:bg-rose-900/30';
                        else if (notif.icon_color?.includes('blue')) bgColor = 'bg-blue-100 dark:bg-blue-900/30';
                        else if (notif.icon_color?.includes('amber')) bgColor = 'bg-amber-100 dark:bg-amber-900/30';
                        else if (notif.icon_color?.includes('purple')) bgColor = 'bg-purple-100 dark:bg-purple-900/30';
                        else bgColor = 'bg-secondary-100 dark:bg-secondary-700';
                        
                        const notificationHtml = `
                            <div class="notification-item relative ${isReadClass} hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all cursor-pointer" data-id="${notif.id}" data-url="${notif.url}">
                                ${readBadge}
                                <div class="flex gap-3 p-4">
                                    <div class="w-10 h-10 rounded-xl ${bgColor} flex items-center justify-center flex-shrink-0">
                                        <i class="fas ${notif.icon || 'fa-bell'} ${notif.icon_color || 'text-secondary-500'} text-lg"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-start justify-between gap-2">
                                            <h6 class="font-semibold text-secondary-800 dark:text-white text-sm">${notif.title}</h6>
                                            <span class="text-xs text-secondary-400">${notif.time_ago || notif.time}</span>
                                        </div>
                                        <p class="text-secondary-600 dark:text-secondary-400 text-sm mt-1">${notif.body || notif.message}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                        list.insertAdjacentHTML('beforeend', notificationHtml);
                    });
                    
                    hasMoreNotifications = data.notifications.next_page_url !== null;
                    notificationsPage++;
                }
                
                isLoadingNotifications = false;
            })
            .catch(err => {
                console.error('Failed to load notifications:', err);
                const list = document.getElementById('notificationsList');
                if (list && list.innerHTML.includes('جاري التحميل')) {
                    list.innerHTML = `
                        <div class="text-center text-danger-500 py-8">
                            <i class="fas fa-exclamation-circle fa-3x mb-3 block"></i>
                            <span>حدث خطأ في تحميل الإشعارات</span>
                        </div>
                    `;
                }
                isLoadingNotifications = false;
            });
    }
    
    // Scroll to load more
    const notificationsList = document.getElementById('notificationsList');
    if (notificationsList) {
        notificationsList.addEventListener('scroll', function() {
            if (this.scrollTop + this.clientHeight >= this.scrollHeight - 100) {
                loadNotifications();
            }
        });
    }
    
    // Mark as read when clicked
    document.addEventListener('click', function(e) {
        const notificationItem = e.target.closest('.notification-item');
        if (notificationItem) {
            const id = notificationItem.dataset.id;
            const url = notificationItem.dataset.url;
            
            fetch(`{{ url("admin/notifications") }}/${id}/read`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(() => {
                if (url && url !== '#') {
                    window.location.href = url;
                } else {
                    loadNotifications(true);
                }
            })
            .catch(() => {
                if (url && url !== '#') {
                    window.location.href = url;
                }
            });
        }
    });
    
    // Mark all as read
    const markAllReadBtn = document.getElementById('markAllReadBtn');
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function() {
            fetch('{{ route("admin.notifications.mark-all-read") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(() => {
                loadNotifications(true);
                showNotification('تم تحديد جميع الإشعارات كمقروءة', 'success');
            })
            .catch(err => {
                console.error('Failed to mark as read:', err);
                showNotification('حدث خطأ أثناء تحديث الإشعارات', 'error');
            });
        });
    }
    
    // Refresh notifications
    const refreshNotificationsBtn = document.getElementById('refreshNotifications');
    if (refreshNotificationsBtn) {
        refreshNotificationsBtn.addEventListener('click', function() {
            loadNotifications(true);
        });
    }
    
    // View all notifications
    const viewAllBtn = document.getElementById('viewAllNotifications');
    if (viewAllBtn) {
        viewAllBtn.addEventListener('click', function(e) {
            e.preventDefault();
            loadNotifications(true);
        });
    }
    
    // Toggle menus
    if (notificationsToggle && notificationsMenu) {
        notificationsToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isHidden = notificationsMenu.classList.contains('hidden');
            if (isHidden) {
                loadNotifications(true);
            }
            notificationsMenu.classList.toggle('hidden');
            if (userMenu && !userMenu.classList.contains('hidden')) {
                userMenu.classList.add('hidden');
            }
        });
    }
    
    if (userMenuToggle && userMenu) {
        userMenuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            userMenu.classList.toggle('hidden');
            if (notificationsMenu && !notificationsMenu.classList.contains('hidden')) {
                notificationsMenu.classList.add('hidden');
            }
            const isOpen = !userMenu.classList.contains('hidden');
            userMenuToggle.setAttribute('data-open', isOpen);
        });
    }
    
    // Close menus on outside click
    document.addEventListener('click', function(e) {
        if (notificationsMenu && !notificationsMenu.contains(e.target) && !notificationsToggle?.contains(e.target)) {
            notificationsMenu.classList.add('hidden');
        }
        if (userMenu && !userMenu.contains(e.target) && !userMenuToggle?.contains(e.target)) {
            userMenu.classList.add('hidden');
            userMenuToggle?.setAttribute('data-open', 'false');
        }
    });
    
    // Auto-refresh notifications every 60 seconds
    setInterval(function() {
        if (notificationsMenu && notificationsMenu.classList.contains('hidden')) {
            fetch('{{ route("admin.notifications.index") }}?page=1&per_page=1')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('notificationBadge');
                    if (data.unread_count > 0) {
                        if (badge) {
                            badge.textContent = data.unread_count;
                            badge.classList.remove('hidden');
                        }
                    } else {
                        if (badge) badge.classList.add('hidden');
                    }
                })
                .catch(err => console.error('Failed to update notification count:', err));
        } else if (notificationsMenu && !notificationsMenu.classList.contains('hidden')) {
            loadNotifications(true);
        }
    }, 60000);
    
    // ======================================
    // Global Search
    // ======================================
    const searchInput = document.getElementById('globalSearch');
    const searchResults = document.getElementById('searchResults');
    const mobileSearchToggle = document.getElementById('mobileSearchToggle');
    const mobileSearchOverlay = document.getElementById('mobileSearchOverlay');
    const mobileSearchInput = document.getElementById('mobileGlobalSearch');
    const mobileSearchResults = document.getElementById('mobileSearchResults');
    
    let searchTimeout;
    
    function performSearch(query, resultsContainer) {
        if (query.length < 2) {
            resultsContainer.classList.add('hidden');
            return;
        }
        
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            fetch(`{{ url("admin/search") }}?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.results && data.results.length > 0) {
                        let html = '';
                        data.results.forEach(item => {
                            html += `
                                <a href="${item.url}" class="flex items-center gap-3 p-3 hover:bg-secondary-50 dark:hover:bg-secondary-700 rounded-xl transition-all duration-200">
                                    <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                        <i class="fas ${item.icon} text-primary-500 text-sm"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm font-medium text-secondary-800 dark:text-white">${item.title}</div>
                                        <div class="text-xs text-secondary-500">${item.subtitle}</div>
                                    </div>
                                </a>
                            `;
                        });
                        resultsContainer.innerHTML = html;
                        resultsContainer.classList.remove('hidden');
                    } else {
                        resultsContainer.innerHTML = '<div class="text-center text-secondary-500 py-4">لا توجد نتائج</div>';
                        resultsContainer.classList.remove('hidden');
                    }
                })
                .catch(err => {
                    console.error('Search failed:', err);
                    resultsContainer.innerHTML = '<div class="text-center text-danger-500 py-4">حدث خطأ في البحث</div>';
                    resultsContainer.classList.remove('hidden');
                });
        }, 500);
    }
    
    if (searchInput && searchResults) {
        searchInput.addEventListener('input', function() {
            performSearch(this.value, searchResults);
        });
        
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });
    }
    
    // Mobile search
    if (mobileSearchToggle && mobileSearchOverlay) {
        mobileSearchToggle.addEventListener('click', function() {
            mobileSearchOverlay.classList.remove('hidden');
            setTimeout(() => mobileSearchInput?.focus(), 100);
        });
        
        document.getElementById('closeMobileSearch')?.addEventListener('click', function() {
            mobileSearchOverlay.classList.add('hidden');
        });
        
        mobileSearchOverlay.addEventListener('click', function(e) {
            if (e.target === mobileSearchOverlay) {
                mobileSearchOverlay.classList.add('hidden');
            }
        });
        
        if (mobileSearchInput && mobileSearchResults) {
            mobileSearchInput.addEventListener('input', function() {
                performSearch(this.value, mobileSearchResults);
            });
        }
    }
    
    // Close search on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (searchResults && !searchResults.classList.contains('hidden')) {
                searchResults.classList.add('hidden');
            }
            if (mobileSearchOverlay && !mobileSearchOverlay.classList.contains('hidden')) {
                mobileSearchOverlay.classList.add('hidden');
            }
        }
    });
});

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    const colors = {
        success: 'bg-success-500',
        error: 'bg-danger-500',
        warning: 'bg-warning-500',
        info: 'bg-info-500'
    };
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    notification.className = `fixed bottom-4 right-4 z-50 ${colors[type]} text-white px-5 py-3 rounded-xl shadow-lg transform transition-all duration-300 translate-x-full flex items-center gap-3`;
    notification.innerHTML = `<i class="fas ${icons[type]}"></i><span>${message}</span>`;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.remove('translate-x-full'), 10);
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}
</script>