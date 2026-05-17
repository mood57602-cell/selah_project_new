<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\StoresController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\InvoiceController;      // تم التصحيح: InvoicesController -> InvoiceController
use App\Http\Controllers\DeliveryController;     // تم التصحيح: DeliveriesController -> DeliveryController
use App\Http\Controllers\AreaController;
use App\Http\Controllers\DeliveryFeeRuleController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PromotionsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SupportTeamController;
use App\Http\Controllers\RequiredDocumentsController;
use App\Http\Controllers\PhoneVerificationsController;
use App\Http\Controllers\DeviceVerificationAttemptsController;
use App\Http\Controllers\OrderMerchantApprovalsController;
use App\Http\Controllers\UserDocumentsController;
use App\Models\Notification;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    
    // ========== Authentication Routes (without middleware) ==========
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login']);
        Route::get('forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot');
        Route::post('forgot-password', [AuthController::class, 'sendResetLink']);
    });

    // ========== Protected Routes ==========
    Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
        
        // ========== Dashboard ==========
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/stats', [DashboardController::class, 'getStatsJson'])->name('stats');
        Route::get('/stats/orders', [DashboardController::class, 'getOrdersStatsJson'])->name('stats.orders');
        Route::get('/stats/order-status', [DashboardController::class, 'getOrderStatusJson'])->name('stats.order-status');
        Route::get('/stats/top-stores', [DashboardController::class, 'getTopStoresJson'])->name('stats.top-stores');
        Route::get('/stats/sparkline', [DashboardController::class, 'getSparklineJson'])->name('stats.sparkline');
        Route::get('/stats/activity', [DashboardController::class, 'getActivityJson'])->name('stats.activity');
        Route::get('/stats/online-users', [DashboardController::class, 'getOnlineUsersJson'])->name('stats.online-users');
        Route::post('/stats/clear-cache', [DashboardController::class, 'clearDashboardCache'])->name('stats.clear-cache');
        
        // ========== Search Routes ==========
        Route::get('/search', function(\Illuminate\Http\Request $request) {
            $query = $request->get('q', '');
            $results = [];
            
            if (strlen($query) >= 2) {
                // Search Users
                $users = \App\Models\User::where('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->limit(5)
                    ->get();
                
                foreach ($users as $user) {
                    $results[] = [
                        'title' => $user->full_name,
                        'subtitle' => 'مستخدم - ' . $user->phone,
                        'url' => route('admin.users.show', $user->id),
                        'icon' => 'fa-user'
                    ];
                }
                
                // Search Stores
                $stores = \App\Models\Store::where('store_name', 'like', "%{$query}%")
                    ->orWhere('address', 'like', "%{$query}%")
                    ->limit(5)
                    ->get();
                
                foreach ($stores as $store) {
                    $results[] = [
                        'title' => $store->store_name,
                        'subtitle' => 'محل - ' . ($store->store_type == 'تاجر' ? 'تاجر' : 'بقالة'),
                        'url' => route('admin.stores.show', $store->id),
                        'icon' => 'fa-store'
                    ];
                }
                
                // Search Orders
                $orders = \App\Models\Order::where('id', 'like', "%{$query}%")
                    ->limit(5)
                    ->get();
                
                foreach ($orders as $order) {
                    $results[] = [
                        'title' => 'طلب #' . $order->id,
                        'subtitle' => 'طلب بقيمة ' . number_format($order->total_amount + $order->delivery_fee, 2) . ' ريال',
                        'url' => route('admin.orders.show', $order->id),
                        'icon' => 'fa-shopping-cart'
                    ];
                }
                
                // Search Products
                $products = \App\Models\Product::where('name', 'like', "%{$query}%")
                    ->limit(5)
                    ->get();
                
                foreach ($products as $product) {
                    $results[] = [
                        'title' => $product->name,
                        'subtitle' => 'منتج - ' . number_format($product->price, 2) . ' ريال',
                        'url' => route('admin.products.show', $product->id),
                        'icon' => 'fa-cube'
                    ];
                }
            }
            
            return response()->json(['results' => $results]);
        })->name('search');
        
        // ========== Users Management ==========
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UsersController::class, 'index'])->name('index');
            Route::get('/create', [UsersController::class, 'create'])->name('create');
            Route::post('/', [UsersController::class, 'store'])->name('store');
            Route::get('/{id}', [UsersController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [UsersController::class, 'edit'])->name('edit');
            Route::put('/{id}', [UsersController::class, 'update'])->name('update');
            Route::delete('/{id}', [UsersController::class, 'destroy'])->name('destroy');
            Route::get('/sparkline', [UsersController::class, 'sparkline'])->name('sparkline');
            
            // Export and bulk operations
            Route::get('/export', [UsersController::class, 'export'])->name('export');
            Route::post('/bulk-delete', [UsersController::class, 'bulkDelete'])->name('bulk-delete');
            Route::post('/bulk-action', [UsersController::class, 'bulkAction'])->name('bulk-action');
            
            // User specific operations
            Route::post('/{id}/toggle-status', [UsersController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{id}/approve', [UsersController::class, 'approveRegistration'])->name('approve');
            Route::post('/{id}/reject', [UsersController::class, 'rejectRegistration'])->name('reject');
            
            // Documents
            Route::get('/{id}/documents', [UsersController::class, 'uploadedDocuments'])->name('documents');
            Route::post('/documents/{documentId}/verify', [UsersController::class, 'verifyDocument'])->name('documents.verify');
            Route::post('/documents/{documentId}/reject', [UsersController::class, 'rejectDocument'])->name('documents.reject');
            
            // Devices
            Route::get('/{id}/devices', [UsersController::class, 'userDevices'])->name('devices');
            Route::post('/devices/{deviceId}/approve', [UsersController::class, 'approveDevice'])->name('devices.approve');
            Route::post('/devices/{deviceId}/block', [UsersController::class, 'blockDevice'])->name('devices.block');
        });
        
        // ========== Stores Management ==========
        Route::prefix('stores')->name('stores.')->group(function () {
            Route::get('/', [StoresController::class, 'index'])->name('index');
            Route::get('/create', [StoresController::class, 'create'])->name('create');
            Route::post('/', [StoresController::class, 'store'])->name('store');
            Route::get('/export', [StoresController::class, 'export'])->name('export');
            Route::post('/bulk-delete', [StoresController::class, 'bulkDelete'])->name('bulk-delete');
            Route::get('/{id}', [StoresController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [StoresController::class, 'edit'])->name('edit');
            Route::put('/{id}', [StoresController::class, 'update'])->name('update');
            Route::delete('/{id}', [StoresController::class, 'destroy'])->name('destroy');
            
            // Store specific operations
            Route::post('/{id}/approve', [StoresController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [StoresController::class, 'reject'])->name('reject');
            Route::post('/{id}/toggle-status', [StoresController::class, 'toggleStatus'])->name('toggle-status');
            
            // Products and orders
            Route::get('/{id}/products', [StoresController::class, 'products'])->name('products');
            Route::get('/{id}/orders', [StoresController::class, 'orders'])->name('orders');
            Route::get('/{id}/invoices', [StoresController::class, 'invoices'])->name('invoices');
        });
        
        // ========== Products Management ==========
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductsController::class, 'index'])->name('index');
            Route::get('/create', [ProductsController::class, 'create'])->name('create');
            Route::post('/', [ProductsController::class, 'store'])->name('store');
            Route::get('/export', [ProductsController::class, 'export'])->name('export');
            Route::get('/low-stock', [ProductsController::class, 'getLowStockProducts'])->name('low-stock');
            Route::get('/{id}', [ProductsController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [ProductsController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ProductsController::class, 'update'])->name('update');
            Route::delete('/{id}', [ProductsController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/toggle-availability', [ProductsController::class, 'toggleAvailability'])->name('toggle');
            Route::post('/{id}/update-stock', [ProductsController::class, 'updateStock'])->name('update-stock');
            
            // Offers
            Route::get('/{id}/offers', [ProductsController::class, 'offers'])->name('offers');
            Route::post('/{id}/offers', [ProductsController::class, 'addOffer'])->name('offers.store');
            Route::put('/offers/{offerId}', [ProductsController::class, 'updateOffer'])->name('offers.update');
            Route::delete('/offers/{offerId}', [ProductsController::class, 'deleteOffer'])->name('offers.destroy');
        });
        
        // ========== Orders Management ==========
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrdersController::class, 'index'])->name('index');
            Route::get('/export', [OrdersController::class, 'export'])->name('export');
            Route::get('/create', [OrdersController::class, 'create'])->name('create');
            Route::post('/', [OrdersController::class, 'store'])->name('store');
            Route::get('/{id}', [OrdersController::class, 'show'])->name('show');
            Route::post('/{id}/status', [OrdersController::class, 'updateStatus'])->name('status');
            Route::post('/{id}/approve-support', [OrdersController::class, 'approveBySupportAction'])->name('approve-support');
            Route::post('/{id}/assign-team', [OrdersController::class, 'assignToSupportTeam'])->name('assign-team');
            Route::post('/{id}/split', [OrdersController::class, 'splitOrder'])->name('split');
            Route::get('/{id}/calculate-fee', [OrdersController::class, 'calculateDeliveryFee'])->name('calculate-fee');
            Route::post('/{id}/set-fee', [OrdersController::class, 'setDeliveryFee'])->name('set-fee');
            Route::post('/{id}/send-to-merchants', [OrdersController::class, 'sendToMerchants'])->name('send');
            Route::post('/{id}/assign-delivery', [OrdersController::class, 'assignDeliveryMan'])->name('assign-delivery');
            Route::post('/{id}/cancel', [OrdersController::class, 'cancelOrder'])->name('cancel');
            Route::get('/{id}/timeline', [OrdersController::class, 'orderTimeline'])->name('timeline');
            Route::get('/{id}/print', [OrdersController::class, 'printOrder'])->name('print');
        });
        
        // ========== Invoices Management ==========
        Route::prefix('invoices')->name('invoices.')->group(function () {
            Route::get('/', [InvoiceController::class, 'index'])->name('index');
            Route::get('/export', [InvoiceController::class, 'export'])->name('export');
            Route::get('/{id}', [InvoiceController::class, 'show'])->name('show');
            Route::get('/statistics', [InvoiceController::class, 'statistics'])->name('statistics');
            Route::get('/order/{orderId}/create', [InvoiceController::class, 'createForOrder'])->name('create-for-order');
            Route::post('/order/{orderId}/merge', [InvoiceController::class, 'mergeInvoices'])->name('merge');
            Route::post('/{id}/send', [InvoiceController::class, 'sendToCustomer'])->name('send');
            Route::post('/{id}/mark-paid', [InvoiceController::class, 'markAsPaid'])->name('mark-paid');
            Route::post('/{id}/add-transaction', [InvoiceController::class, 'addTransaction'])->name('add-transaction');
            Route::post('/{id}/cancel', [InvoiceController::class, 'cancel'])->name('cancel');
            Route::get('/{id}/download', [InvoiceController::class, 'downloadPDF'])->name('download');
        });
        
        // ========== Deliveries Management ==========
        Route::prefix('deliveries')->name('deliveries.')->group(function () {
            Route::get('/', [DeliveryController::class, 'index'])->name('index');
            Route::get('/export', [DeliveryController::class, 'export'])->name('export');
            Route::get('/stats', [DeliveryController::class, 'getStatsJson'])->name('stats');
            Route::get('/{id}', [DeliveryController::class, 'show'])->name('show');
            Route::post('/{id}/status', [DeliveryController::class, 'updateStatus'])->name('status');
            Route::post('/{id}/assign', [DeliveryController::class, 'assignMan'])->name('assign');
            Route::get('/{id}/track', [DeliveryController::class, 'trackDelivery'])->name('track');
            Route::get('/{id}/tracking-data', [DeliveryController::class, 'getTrackingData'])->name('tracking-data');
            Route::get('/history', [DeliveryController::class, 'deliveryHistory'])->name('history');
            Route::get('/performance/report', [DeliveryController::class, 'performanceReport'])->name('performance');
        });

        // ========== Areas Management ==========
        // ========== Areas Management ==========
        Route::prefix('areas')->name('areas.')->group(function () {
            Route::get('/', [AreaController::class, 'index'])->name('index');
            Route::get('/create', [AreaController::class, 'create'])->name('create');
            Route::post('/', [AreaController::class, 'store'])->name('store');
            Route::get('/{id}', [AreaController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [AreaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AreaController::class, 'update'])->name('update');
            Route::delete('/{id}', [AreaController::class, 'destroy'])->name('destroy');
            Route::get('/map/view', [AreaController::class, 'mapView'])->name('map');
            Route::get('/data/map', [AreaController::class, 'getMapData'])->name('map-data');
            Route::get('/{id}/geojson', [AreaController::class, 'getAreaGeoJson'])->name('geojson');
            Route::get('/{id}/stats', [AreaController::class, 'getAreaStats'])->name('stats');
        });

        // ========== Delivery Fee Rules Management ==========
        Route::prefix('delivery-fee-rules')->name('delivery-fee-rules.')->group(function () {
            Route::get('/', [DeliveryFeeRuleController::class, 'index'])->name('index');
            Route::get('/create', [DeliveryFeeRuleController::class, 'create'])->name('create');
            Route::post('/', [DeliveryFeeRuleController::class, 'store'])->name('store');
            Route::get('/{id}', [DeliveryFeeRuleController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [DeliveryFeeRuleController::class, 'edit'])->name('edit');
            Route::put('/{id}', [DeliveryFeeRuleController::class, 'update'])->name('update');
            Route::delete('/{id}', [DeliveryFeeRuleController::class, 'destroy'])->name('destroy');
            Route::post('/test', [DeliveryFeeRuleController::class, 'test'])->name('test');
            Route::get('/all', [DeliveryFeeRuleController::class, 'getAllRules'])->name('all');
        });

        // ========== Payment Methods Management ==========
        Route::prefix('payment-methods')->name('payment-methods.')->group(function () {
            Route::get('/', [PaymentMethodController::class, 'index'])->name('index');
            Route::get('/create', [PaymentMethodController::class, 'create'])->name('create');
            Route::post('/', [PaymentMethodController::class, 'store'])->name('store');
            Route::get('/{id}', [PaymentMethodController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PaymentMethodController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PaymentMethodController::class, 'update'])->name('update');
            Route::delete('/{id}', [PaymentMethodController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/toggle', [PaymentMethodController::class, 'toggleStatus'])->name('toggle');
            Route::get('/active', [PaymentMethodController::class, 'getActiveMethods'])->name('active');
        });
        
        // ========== Promotions Management ==========
        Route::prefix('promotions')->name('promotions.')->group(function () {
            Route::get('/', [PromotionsController::class, 'index'])->name('index');
            Route::get('/create', [PromotionsController::class, 'create'])->name('create');
            Route::post('/', [PromotionsController::class, 'store'])->name('store');
            Route::get('/{id}', [PromotionsController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PromotionsController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PromotionsController::class, 'update'])->name('update');
            Route::post('/{id}/payment-status', [PromotionsController::class, 'updatePaymentStatus'])->name('payment-status');
            Route::post('/{id}/toggle', [PromotionsController::class, 'toggleStatus'])->name('toggle');
            Route::post('/{id}/approve', [PromotionsController::class, 'approve'])->name('approve');
            Route::delete('/{id}', [PromotionsController::class, 'destroy'])->name('destroy');
            Route::get('/active', [PromotionsController::class, 'getActivePromotions'])->name('active');
        });

        // ========== Phone Verifications ==========
        Route::prefix('phone-verifications')->name('phone-verifications.')->group(function () {
            Route::get('/', [PhoneVerificationsController::class, 'index'])->name('index');
            Route::get('/{id}', [PhoneVerificationsController::class, 'show'])->name('show');
            Route::post('/{id}/verify', [PhoneVerificationsController::class, 'verify'])->name('verify');
            Route::post('/{id}/block', [PhoneVerificationsController::class, 'block'])->name('block');
            Route::post('/{id}/resend', [PhoneVerificationsController::class, 'resendCode'])->name('resend');
        });

        // ========== Device Verification Attempts ==========
        Route::prefix('device-verification-attempts')->name('device-verification-attempts.')->group(function () {
            Route::get('/', [DeviceVerificationAttemptsController::class, 'index'])->name('index');
            Route::get('/{id}', [DeviceVerificationAttemptsController::class, 'show'])->name('show');
            Route::post('/{id}/block', [DeviceVerificationAttemptsController::class, 'block'])->name('block');
            Route::post('/{id}/approve', [DeviceVerificationAttemptsController::class, 'approve'])->name('approve');
        });

        // ========== Order Merchant Approvals ==========
        Route::prefix('order-merchant-approvals')->name('order-merchant-approvals.')->group(function () {
            Route::get('/', [OrderMerchantApprovalsController::class, 'index'])->name('index');
            Route::get('/{id}', [OrderMerchantApprovalsController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [OrderMerchantApprovalsController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [OrderMerchantApprovalsController::class, 'reject'])->name('reject');
            Route::get('/order/{orderId}', [OrderMerchantApprovalsController::class, 'getForOrder'])->name('for-order');
        });

        // ========== Required Documents ==========
        Route::prefix('required-documents')->name('required-documents.')->group(function () {
            Route::get('/', [RequiredDocumentsController::class, 'index'])->name('index');
            Route::get('/create', [RequiredDocumentsController::class, 'create'])->name('create');
            Route::post('/', [RequiredDocumentsController::class, 'store'])->name('store');
            Route::get('/{id}', [RequiredDocumentsController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [RequiredDocumentsController::class, 'edit'])->name('edit');
            Route::put('/{id}', [RequiredDocumentsController::class, 'update'])->name('update');
            Route::delete('/{id}', [RequiredDocumentsController::class, 'destroy'])->name('destroy');
            Route::get('/role/{role}', [RequiredDocumentsController::class, 'getForRole'])->name('for-role');
        });

        // ========== Support Teams ==========
        Route::prefix('support-teams')->name('support-teams.')->group(function () {
            Route::get('/', [SupportTeamController::class, 'index'])->name('index');
            Route::get('/export/{type}', [SupportTeamController::class, 'export'])->name('export');
            Route::get('/online-status', [SupportTeamController::class, 'onlineStatus'])->name('online-status');
            Route::get('/{id}', [SupportTeamController::class, 'show'])->where('id', '[0-9]+')->name('show');
            Route::post('/{id}/toggle-status', [SupportTeamController::class, 'toggleStatus'])->where('id', '[0-9]+')->name('toggle-status');
            Route::get('/create', [SupportTeamController::class, 'create'])->name('create');
            Route::post('/', [SupportTeamController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [SupportTeamController::class, 'edit'])->where('id', '[0-9]+')->name('edit');
            Route::put('/{id}', [SupportTeamController::class, 'update'])->where('id', '[0-9]+')->name('update');
            Route::delete('/{id}', [SupportTeamController::class, 'destroy'])->where('id', '[0-9]+')->name('destroy');
        });

        // ========== User Documents ==========
        Route::prefix('user-documents')->name('user-documents.')->group(function () {
            Route::get('/', [UserDocumentsController::class, 'index'])->name('index');
            Route::get('/user/{userId}', [UserDocumentsController::class, 'getUserDocuments'])->name('user');
            Route::post('/{id}/verify', [UserDocumentsController::class, 'verify'])->name('verify');
            Route::post('/{id}/reject', [UserDocumentsController::class, 'reject'])->name('reject');
            Route::delete('/{id}', [UserDocumentsController::class, 'destroy'])->name('destroy');
        });

        // ========== System Settings ==========
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::post('/general', [SettingsController::class, 'updateGeneral'])->name('general');
            Route::post('/sms', [SettingsController::class, 'updateSMS'])->name('sms');
            Route::post('/email', [SettingsController::class, 'updateEmail'])->name('email');
            Route::post('/payment', [SettingsController::class, 'updatePayment'])->name('payment');
            Route::post('/app', [SettingsController::class, 'updateApp'])->name('app');
            Route::post('/product-prices', [SettingsController::class, 'updateProductPrices'])->name('product-prices');
            Route::post('/delivery-prices', [SettingsController::class, 'updateDeliveryPrices'])->name('delivery-prices');
            Route::post('/notifications', [SettingsController::class, 'updateNotifications'])->name('notifications');
            Route::post('/backup', [SettingsController::class, 'backupDatabase'])->name('backup');
            Route::post('/clear-cache', [SettingsController::class, 'clearCache'])->name('clear-cache');
            Route::get('/{key}', [SettingsController::class, 'getSetting'])->name('get');
            Route::post('/{key}', [SettingsController::class, 'updateSetting'])->name('update');
        });

        // ========== Reports ==========
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/users', [ReportController::class, 'usersReport'])->name('users');
            Route::get('/stores', [ReportController::class, 'storesReport'])->name('stores');
            Route::get('/orders', [ReportController::class, 'ordersReport'])->name('orders');
            Route::get('/financial', [ReportController::class, 'financialReport'])->name('financial');
            Route::get('/products', [ReportController::class, 'productsReport'])->name('products');
            Route::get('/delivery', [ReportController::class, 'deliveryReport'])->name('delivery');
            
            // Export routes
            Route::get('/export/excel/{type}', [ReportsController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf/{type}', [ReportsController::class, 'exportPDF'])->name('export.pdf');
        });

        // ========== Notifications API ==========
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [DashboardController::class, 'getNotifications'])->name('index');
            Route::post('/{id}/read', [DashboardController::class, 'markNotificationAsRead'])->name('read');
            Route::post('/mark-all-read', [DashboardController::class, 'markAllNotificationsAsRead'])->name('mark-all-read');
            Route::delete('/{id}', [DashboardController::class, 'deleteNotification'])->name('delete');
        });

        // ========== Logout ==========
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    });
});