<!-- Modern Footer - Tailwind Version -->
<footer class="main-footer bg-white dark:bg-secondary-800 border-t border-secondary-200 dark:border-secondary-700 py-4 px-4 sm:px-6 lg:px-8 mt-auto">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <!-- Copyright -->
        <div class="flex items-center gap-2 text-secondary-500 dark:text-secondary-400 text-sm">
            <i class="fas fa-copyright fa-sm"></i>
            <span>جميع الحقوق محفوظة &copy; "شركة صلة"</span>
        </div>
        
        <!-- Stats & Version -->
        <div class="flex items-center gap-4">
            <!-- Online Users -->
            <div class="flex items-center gap-2 text-sm text-secondary-500 dark:text-secondary-400">
                <i class="fas fa-users"></i>
                <span>المتصلون:</span>
                <span id="onlineUsers" class="font-semibold text-primary-600 dark:text-primary-400">0</span>
            </div>
            
            <!-- Server Time -->
            <div class="flex items-center gap-2 text-sm text-secondary-500 dark:text-secondary-400">
                <i class="fas fa-clock"></i>
                <span id="serverTime">{{ now()->format('H:i') }}</span>
            </div>
            
            <!-- Version Badge -->
            <div class="version-badge inline-flex items-center gap-2 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-xs text-secondary-600 dark:text-secondary-400 hover:bg-primary-500 hover:text-white transition-all duration-200 cursor-pointer" data-tooltip="آخر تحديث: {{ date('Y-m-d') }}">
                <i class="fas fa-code-branch"></i>
                <span>الإصدار 1.0.0</span>
            </div>
            
            <!-- Scroll to Top Button -->
            <button class="scroll-to-top w-9 h-9 rounded-full bg-secondary-100 dark:bg-secondary-700 text-secondary-600 dark:text-secondary-400 hover:bg-primary-500 hover:text-white transition-all duration-200 flex items-center justify-center" id="scrollToTop" data-tooltip="العودة للأعلى">
                <i class="fas fa-arrow-up text-sm"></i>
            </button>
        </div>
    </div>
    
    <!-- Quick Links -->
    <div class="flex flex-wrap items-center justify-center gap-3 mt-3 pt-3 text-xs text-secondary-400 dark:text-secondary-500 border-t border-secondary-200 dark:border-secondary-700">
        <a href="#" class="hover:text-primary-600 transition-colors">سياسة الخصوصية</a>
        <span>|</span>
        <a href="#" class="hover:text-primary-600 transition-colors">شروط الاستخدام</a>
        <span>|</span>
        <a href="#" class="hover:text-primary-600 transition-colors">خريطة الموقع</a>
        <span>|</span>
        <a href="#" class="hover:text-primary-600 transition-colors">الدعم الفني</a>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ======================================
    // Scroll to Top
    // ======================================
    const scrollBtn = document.getElementById('scrollToTop');
    if (scrollBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollBtn.classList.remove('opacity-0', 'invisible');
                scrollBtn.classList.add('opacity-100', 'visible');
            } else {
                scrollBtn.classList.remove('opacity-100', 'visible');
                scrollBtn.classList.add('opacity-0', 'invisible');
            }
        });
        
        scrollBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Initial state
        scrollBtn.classList.add('opacity-0', 'invisible');
    }
    
    // ======================================
    // Update Online Users
    // ======================================
    function updateOnlineUsers() {
        fetch('{{ route("admin.stats.online-users") }}')
            .then(res => res.json())
            .then(data => {
                const element = document.getElementById('onlineUsers');
                if (element) element.textContent = data.count || 0;
            })
            .catch(err => console.error('Failed to load online users:', err));
    }
    
    updateOnlineUsers();
    setInterval(updateOnlineUsers, 60000);
    
    // ======================================
    // Update Server Time
    // ======================================
    function updateServerTime() {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const element = document.getElementById('serverTime');
        if (element) element.textContent = `${hours}:${minutes}`;
    }
    
    setInterval(updateServerTime, 1000);
    updateServerTime();
});
</script>