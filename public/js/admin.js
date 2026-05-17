/**
 * لوحة التحكم المتطورة - الإصدار 3.0
 * ملف JavaScript الرئيسي مع تحسينات الأداء والتوافق
 */

(function($) {
    'use strict';

    // ========== التهيئة الرئيسية ==========
    $(document).ready(function() {
        initSidebar();
        initHeader();
        initForms();
        initTables();
        initNotifications();
        initDarkMode();
        initRippleEffect();
        initTooltips();
        initCharts();
        initDataTables();
        initMobileMenu();
        initResizeHandler();
    });

    // ========== إدارة القائمة الجانبية ==========
    function initSidebar() {
        // حفظ حالة القائمة في التخزين المحلي
        const sidebarState = localStorage.getItem('sidebarCollapsed');
        if (sidebarState === 'true' && window.innerWidth > 991) {
            $('.wrapper').addClass('sidebar-collapse');
        }

        // تبديل القائمة الجانبية
        $('#sidebarToggle').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (window.innerWidth <= 991) {
                // على الشاشات الصغيرة، نظهر/نخفي القائمة
                $('.main-sidebar').toggleClass('show');
            } else {
                // على الشاشات الكبيرة، نصغر/نوسع القائمة
                $('.wrapper').toggleClass('sidebar-collapse');
                
                // حفظ الحالة
                const isCollapsed = $('.wrapper').hasClass('sidebar-collapse');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
                
                // إعادة ضبط تخطيط الجداول إذا كانت موجودة
                setTimeout(() => {
                    if ($.fn.DataTable) {
                        $('.dataTable').each(function() {
                            $(this).DataTable().columns.adjust().responsive.recalc();
                        });
                    }
                    AOS.refresh();
                }, 300);
            }
        });

        // إغلاق القائمة الجانبية عند النقر خارجها على الشاشات الصغيرة
        $(document).on('click', function(e) {
            if (window.innerWidth <= 991) {
                if (!$(e.target).closest('.main-sidebar').length && 
                    !$(e.target).closest('#sidebarToggle').length) {
                    $('.main-sidebar').removeClass('show');
                }
            }
        });

        // القوائم المنسدلة في الشريط الجانبي
        $('.nav-item.has-treeview > .nav-link').on('click', function(e) {
            const href = $(this).attr('href');
            
            // إذا كان رابطًا حقيقيًا (ليس مجرد placeholder)
            if (href && href !== '#' && href !== '' && !href.endsWith('/#')) {
                return true;
            }
            
            e.preventDefault();
            
            const $parent = $(this).parent('.nav-item.has-treeview');
            const $submenu = $parent.children('.nav-treeview');
            
            // إغلاق القوائم الأخرى المفتوحة (اختياري)
            $parent.siblings('.has-treeview.menu-open').each(function() {
                $(this).removeClass('menu-open');
                $(this).children('.nav-treeview').slideUp(200);
            });
            
            // تبديل القائمة الحالية
            if ($parent.hasClass('menu-open')) {
                $parent.removeClass('menu-open');
                $submenu.slideUp(200);
            } else {
                $parent.addClass('menu-open');
                $submenu.slideDown(200);
            }
        });

        // تحديد العنصر النشط في القائمة
        setActiveMenuItem();
        
        // تفعيل التمرير السلس للروابط الداخلية
        $('.nav-link[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this.hash);
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });
    }

    // ========== معالج تغيير حجم النافذة ==========
    function initResizeHandler() {
        let resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth > 991) {
                    $('.main-sidebar').removeClass('show');
                }
                
                // إعادة ضبط الجداول
                if ($.fn.DataTable) {
                    $('.dataTable').each(function() {
                        $(this).DataTable().columns.adjust();
                    });
                }
            }, 250);
        });
    }

    // ========== تحديد العنصر النشط في القائمة ==========
    function setActiveMenuItem() {
        const currentPath = window.location.pathname;
        const currentUrl = window.location.href;
        
        $('.nav-link').each(function() {
            const linkPath = $(this).attr('href');
            
            if (!linkPath || linkPath === '#') return;
            
            // مقارنة دقيقة للمسارات
            if (currentPath === linkPath || currentUrl === linkPath || 
                (linkPath !== '/' && currentPath.includes(linkPath))) {
                
                $(this).addClass('active');
                
                // فتح القائمة الأصل إذا كان العنصر في قائمة فرعية
                $(this).parents('.nav-item.has-treeview').each(function() {
                    $(this).addClass('menu-open');
                    $(this).children('.nav-treeview').show();
                });
            }
        });
    }

    // ========== قائمة الموبايل ==========
    function initMobileMenu() {
        // إضافة زر إغلاق للقائمة الجانبية على الموبايل
        if ($('.main-sidebar .mobile-close-btn').length === 0) {
            const closeBtn = $('<button class="mobile-close-btn d-lg-none"><i class="fas fa-times"></i></button>');
            $('.main-sidebar').prepend(closeBtn);
            
            closeBtn.on('click', function() {
                $('.main-sidebar').removeClass('show');
            });
        }
    }

    // ========== إدارة الهيدر العلوي ==========
    function initHeader() {
        // تحديث الإشعارات
        updateNotifications();
        setInterval(updateNotifications, 30000); // كل 30 ثانية
        
        // تبديل الوضع الليلي
        $('#darkModeToggle').on('click', function() {
            toggleDarkMode();
        });
        
        // البحث
        $('#searchToggle').on('click', function() {
            $('#searchOverlay').fadeIn(300);
            setTimeout(() => $('.search-input').focus(), 300);
        });
        
        $('#closeSearch').on('click', function() {
            $('#searchOverlay').fadeOut(300);
        });
        
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('#searchOverlay').is(':visible')) {
                $('#searchOverlay').fadeOut(300);
            }
        });
    }

    // ========== تحديث الإشعارات ==========
    function updateNotifications() {
        $.ajax({
            url: '/admin/notifications/unread-count',
            method: 'GET',
            success: function(response) {
                if (response.count > 0) {
                    $('#notificationBadge').text(response.count).show();
                } else {
                    $('#notificationBadge').hide();
                }
            },
            error: function() {
                console.log('فشل في تحديث الإشعارات');
            }
        });
    }

    // ========== إدارة الوضع الليلي ==========
    function toggleDarkMode() {
        $('body').toggleClass('dark-mode');
        
        const isDark = $('body').hasClass('dark-mode');
        localStorage.setItem('darkMode', isDark);
        updateDarkModeIcon(isDark);
        
        // تحديث الرسوم البيانية إذا وجدت
        if (window.darkModeChart) {
            window.darkModeChart.update();
        }
    }

    function initDarkMode() {
        const darkMode = localStorage.getItem('darkMode');
        
        if (darkMode === 'true') {
            $('body').addClass('dark-mode');
            updateDarkModeIcon(true);
        } else {
            updateDarkModeIcon(false);
        }
    }

    function updateDarkModeIcon(isDark) {
        const $icon = $('#darkModeToggle i');
        if (isDark) {
            $icon.removeClass('fa-moon').addClass('fa-sun');
            $('#darkModeToggle').attr('title', 'الوضع النهاري');
        } else {
            $icon.removeClass('fa-sun').addClass('fa-moon');
            $('#darkModeToggle').attr('title', 'الوضع الليلي');
        }
    }

    // ========== تحسينات النماذج ==========
    function initForms() {
        // تعطيل زر الإرسال بعد النقر لمنع الإرسال المزدوج
        $('form').on('submit', function() {
            const submitBtn = $(this).find('[type="submit"]');
            if (submitBtn.length && !submitBtn.hasClass('no-disable')) {
                submitBtn.prop('disabled', true);
                submitBtn.html('<span class="spinner-border spinner-border-sm ms-2"></span> جاري الإرسال...');
            }
        });

        // التحقق من صحة النماذج
        $('form[data-validate]').on('submit', function(e) {
            if (!validateForm($(this))) {
                e.preventDefault();
                return false;
            }
        });

        // تحسين حقول الإدخال
        $('.form-control').on('focus', function() {
            $(this).closest('.form-group').addClass('focused');
        }).on('blur', function() {
            $(this).closest('.form-group').removeClass('focused');
        });
    }

    // ========== التحقق من صحة النموذج ==========
    function validateForm($form) {
        let isValid = true;
        
        $form.find('[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        return isValid;
    }

    // ========== تحسينات الجداول ==========
    function initTables() {
        // فرز الجداول
        $('.table-sortable').each(function() {
            const $table = $(this);
            $table.find('th[data-sort]').on('click', function() {
                const index = $(this).index();
                const order = $(this).data('order') || 'asc';
                
                sortTable($table, index, order);
                
                $(this).data('order', order === 'asc' ? 'desc' : 'asc');
            });
        });

        // بحث في الجدول
        $('.table-search').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            const tableId = $(this).data('table');
            
            $(`#${tableId} tbody tr`).each(function() {
                const text = $(this).text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });
    }

    // ========== فرز الجدول ==========
    function sortTable($table, column, order) {
        const rows = $table.find('tbody tr').get();
        
        rows.sort(function(a, b) {
            let aValue = $(a).find('td').eq(column).text().trim();
            let bValue = $(b).find('td').eq(column).text().trim();
            
            // محاولة تحويل إلى رقم إذا كان رقماً
            if (!isNaN(aValue) && !isNaN(bValue)) {
                aValue = parseFloat(aValue);
                bValue = parseFloat(bValue);
            }
            
            if (order === 'asc') {
                return aValue > bValue ? 1 : -1;
            } else {
                return aValue < bValue ? 1 : -1;
            }
        });
        
        $.each(rows, function(index, row) {
            $table.find('tbody').append(row);
        });
    }

    // ========== تأثير التموج عند النقر ==========
    function initRippleEffect() {
        $('.btn, .nav-link').on('click', function(e) {
            const ripple = $('<span class="ripple"></span>');
            const x = e.clientX - $(this).offset().left;
            const y = e.clientY - $(this).offset().top;
            
            ripple.css({
                left: x,
                top: y,
                width: $(this).width(),
                height: $(this).width()
            });
            
            $(this).append(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 1000);
        });
    }

    // ========== تفعيل التلميحات ==========
    function initTooltips() {
        if (typeof bootstrap !== 'undefined') {
            const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
        }
    }

    // ========== تفعيل الرسوم البيانية ==========
    function initCharts() {
        if (typeof Chart === 'undefined') return;
        
        $('[data-chart]').each(function() {
            const config = $(this).data('chart');
            if (config) {
                new Chart($(this), config);
            }
        });
    }

    // ========== تفعيل DataTables ==========
    function initDataTables() {
        if (!$.fn.DataTable) return;
        
        $('.dataTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Arabic.json'
            },
            responsive: true,
            autoWidth: false,
            pageLength: 25,
            order: [],
            columnDefs: [
                { orderable: false, targets: 'no-sort' }
            ],
            drawCallback: function() {
                $('[data-bs-toggle="tooltip"]').each(function() {
                    if (typeof bootstrap !== 'undefined') {
                        new bootstrap.Tooltip(this);
                    }
                });
            }
        });
    }

    // ========== تأكيد الحذف ==========
    window.confirmDelete = function(message, url) {
        if (confirm(message || 'هل أنت متأكد من الحذف؟')) {
            showLoading();
            
            const form = $('<form>', {
                method: 'POST',
                action: url,
                style: 'display: none'
            });
            
            form.append('@csrf');
            form.append('@method("DELETE")');
            
            $('body').append(form);
            form.submit();
        }
    };

    // ========== معاينة الصور ==========
    window.previewImage = function(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                $('#' + previewId).attr('src', e.target.result).show();
            };
            
            reader.readAsDataURL(input.files[0]);
        }
    };

    // ========== تصدير الجدول ==========
    window.exportTable = function(tableId, format) {
        const $table = $('#' + tableId);
        
        if (format === 'excel') {
            const html = $table.prop('outerHTML');
            const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            const url = URL.createObjectURL(blob);
            
            const link = document.createElement('a');
            link.href = url;
            link.download = `table_${new Date().getTime()}.xls`;
            link.click();
            
            URL.revokeObjectURL(url);
        } else if (format === 'pdf') {
            showNotification('تصدير PDF قيد التطوير', 'info');
        }
    };

    // ========== تحميل البيانات ==========
    window.showLoading = function() {
        if ($('.loading').length === 0) {
            const loader = `
                <div class="loading">
                    <div class="spinner"></div>
                </div>
            `;
            $('body').append(loader);
        }
    };

    window.hideLoading = function() {
        $('.loading').fadeOut(300, function() {
            $(this).remove();
        });
    };

    // ========== عرض الإشعارات ==========
    window.showNotification = function(message, type = 'success') {
        const types = {
            success: 'alert-success',
            error: 'alert-danger',
            warning: 'alert-warning',
            info: 'alert-info'
        };
        
        const notification = $(`
            <div class="alert ${types[type]} alert-dismissible fade show" role="alert" style="position: fixed; top: 80px; left: 20px; z-index: 9999; min-width: 300px; max-width: 400px; box-shadow: var(--shadow-lg);">
                <div class="d-flex align-items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'} me-2"></i>
                    <div class="flex-grow-1">${message}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    };

    // ========== تحديث البيانات ==========
    window.refreshData = function(url, callback) {
        showLoading();
        
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (callback) callback(response);
                showNotification('تم تحديث البيانات بنجاح', 'success');
            },
            error: function() {
                showNotification('فشل في تحديث البيانات', 'error');
            },
            complete: function() {
                hideLoading();
            }
        });
    };

})(jQuery);