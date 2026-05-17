<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserDevice;
use App\Models\RequiredDocument;
use App\Models\Store;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Response;
use Carbon\Carbon;
use App\Models\ActivityLog;

class UsersController extends Controller
{
    /**
     * عرض قائمة المستخدمين
     */
    public function index(Request $request)
    {
        $query = User::query();
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            // support users only see/store owners within their area
            $query->where('area_id', $me->area_id)
                  ->where('role', 'مالك_محل');
        }
        
        // تصفية حسب الدور
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }
        
        // تصفية حسب حالة التسجيل
        if ($request->has('registration_status') && $request->registration_status != '') {
            $query->where('registration_status', $request->registration_status);
        }
        
        // تصفية حسب حالة النشاط
        if ($request->has('is_active') && $request->is_active != '') {
            $query->where('is_active', $request->is_active);
        }
        
        // تصفية حسب المنطقة
        if ($request->has('area_id') && $request->area_id != '') {
            $query->where('area_id', $request->area_id);
        }
        
        // البحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('father_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }
        
        // الترتيب
        $query->latest();
        
        $users = $query->paginate(15);
        
        // إحصائيات سريعة (محددة حسب صلاحيات موظف الدعم إذا لزم)
        if ($me && $me->isSupport()) {
            $areaId = $me->area_id;
            $stats = [
                'total' => User::where('area_id', $areaId)->where('role', 'مالك_محل')->count(),
                'pending' => User::where('registration_status', 'قيد_المراجعة')->where('area_id', $areaId)->where('role', 'مالك_محل')->count(),
                'active' => User::where('is_active', true)->where('area_id', $areaId)->where('role', 'مالك_محل')->count(),
                'inactive' => User::where('is_active', false)->where('area_id', $areaId)->where('role', 'مالك_محل')->count(),
            ];
        } else {
            $stats = [
                'total' => User::count(),
                'pending' => User::where('registration_status', 'قيد_المراجعة')->count(),
                'active' => User::where('is_active', true)->count(),
                'inactive' => User::where('is_active', false)->count(),
            ];
        }
        
        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * بيانات Sparkline لعدد المستخدمين خلال الأيام القليلة الماضية
     */
    public function sparkline(Request $request)
    {
        $days = 14;
        $start = Carbon::now()->subDays($days - 1)->startOfDay();
        $end = Carbon::now()->endOfDay();

        $raw = User::whereBetween('created_at', [$start, $end])
            ->selectRaw("DATE(created_at) as date, COUNT(*) as count")
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $data = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = Carbon::now()->subDays($i)->format('Y-m-d');
            $data[] = isset($raw[$d]) ? (int) $raw[$d] : 0;
        }

        return response()->json($data);
    }

    /**
     * حذف جماعي للمستخدمين)
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer'
        ]);

        $ids = $request->input('ids', []);
        $deleted = 0;
        $skipped = 0;

        foreach ($ids as $id) {
            $user = User::find($id);
            if (! $user) {
                $skipped++; continue;
            }
            try {
                $this->ensureSupportCanManage($user);
            } catch (\Exception $e) {
                $skipped++; continue;
            }

            if ($user->stores()->count() > 0) {
                $skipped++; continue;
            }

            $user->delete();
            $deleted++;
        }

        return response()->json(['deleted' => $deleted, 'skipped' => $skipped]);
    }

   
    public function bulkAction(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
            'action' => 'required|string|in:activate,deactivate'
        ]);

        $ids = $request->input('ids', []);
        $action = $request->input('action');
        $updated = 0;
        $skipped = 0;

        foreach ($ids as $id) {
            $user = User::find($id);
            if (! $user) { $skipped++; continue; }

            try {
                $this->ensureSupportCanManage($user);
            } catch (\Exception $e) {
                $skipped++; continue;
            }

            $target = $action === 'activate';
            $user->is_active = $target;
            $user->save();
            $updated++;

            try {
                \App\Models\ActivityLog::log(auth()->user(), 'user_bulk_' . $action, "{$action} user #{$user->id}", 'user', $user->id, ['action' => $action]);
            } catch (\Exception $e) {
            }
        }

        return response()->json(['updated' => $updated, 'skipped' => $skipped]);
    }

    
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        $users = User::with('area')->get();

        $filename = 'users-' . date('YmdHis') . '.' . ($format === 'pdf' ? 'pdf' : 'csv');

        $callback = function() use ($users) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Role', 'Area']);
            foreach ($users as $u) {
                fputcsv($out, [
                    $u->id,
                    $u->full_name ?? trim("{$u->first_name} {$u->father_name} {$u->grandfather_name} {$u->last_name}"),
                    $u->email,
                    $u->phone,
                    $u->role,
                    optional($u->area)->name,
                ]);
            }
            fclose($out);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    
     // عرض نموذج إضافة مستخدم جديد
    
    public function create()
    {
        if (! Gate::allows('create_users')) abort(403);
        
        $areas = \App\Models\Area::all();
        $me = Auth::user();
        $defaultAreaId = null;
        if ($me && $me->isSupport()) {
            $defaultAreaId = $me->area_id;
        }

        return view('admin.users.create', compact('areas', 'defaultAreaId'));
    }

   
    public function store(Request $request)
    {
        if (! Gate::allows('create_users')) abort(403);
        
        // التحقق من الصلاحيات حسب الدور المطلوب
        $requestedRole = $request->input('role');
        $currentUser = Auth::user();
        
        if ($requestedRole === 'مدير' || $requestedRole === 'دعم') {
            if (!$currentUser->isAdmin()) {
                return redirect()->back()
                    ->with('error', 'ليس لديك صلاحية لإنشاء مستخدمين بدور مدير أو دعم')
                    ->withInput();
            }
        }

        $allowedRoles = ['مالك_محل']; // الجميع يمكنهم إنشاء مالك محل
        if ($currentUser->isAdmin()) {
            $allowedRoles = ['مدير', 'دعم', 'مالك_محل']; // المدير يمكنه إنشاء جميع الأدوار
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'grandfather_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:ذكر,أنثى',
            'birth_date' => 'required|date',
            'nationality' => 'required|string|max:255',
            'phone' => 'required|string|unique:users|max:20',
            'email' => 'nullable|email|unique:users|max:255',
            'password' => 'required|string|min:8',
            'address' => 'required|string',
            'id_card_type' => 'required|in:هوية_وطنية,جواز_سفر,بطاقة_عائلية',
            'id_number' => 'required|string|unique:users|max:50',
            'issue_date' => 'required|date',
            'expiry_date' => 'required|date|after:issue_date',
            'place_of_issue' => 'required|string|max:255',
            'role' => 'required|in:' . implode(',', $allowedRoles),
            'owner_type' => 'required_if:role,مالك_محل|in:فرد,شركة',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        $data['full_name'] = trim("{$request->first_name} {$request->father_name} {$request->grandfather_name} {$request->last_name}");
        // افتراضياً اجعل المستخدم في حالة انتظار المراجعة
        $data['registration_status'] = 'قيد_المراجعة';
        $data['is_active'] = false;

        // إذا كان منشئ المستخدم موظف دعم، فرض منطقة المستخدم بنفس منطقته
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            $data['area_id'] = $me->area_id;
            if (isset($data['store_area_id'])) {
                $data['store_area_id'] = $me->area_id;
            }
        }

        $user = User::create($data);

        // إذا تم تمرير بيانات محل عند إنشاء مالك محل، يتم إنشاء المحل تلقائياً
        if ($user->role === 'مالك_محل') {
            $storeName = $request->input('store_name');
            $storeType = $request->input('store_type') ?: $request->input('store_kind');
            if ($storeName && $storeType) {
                $storeData = [
                    'user_id' => $user->id,
                    'store_type' => $storeType,
                    'store_name' => $storeName,
                    'latitude' => $request->input('store_latitude') ?: $request->input('location_latitude'),
                    'longitude' => $request->input('store_longitude') ?: $request->input('location_longitude'),
                    'address' => $request->input('store_address') ?: $request->input('address'),
                    'area_id' => $request->input('store_area_id') ?: $user->area_id,
                    'is_approved' => false,
                ];

                $store = Store::create($storeData);

                if ($store->store_type === 'تاجر' && class_exists(\App\Models\Product::class)) {
                    for ($i = 1; $i <= 3; $i++) {
                        \App\Models\Product::create([
                            'store_id' => $store->id,
                            'name' => "منتج تجريبي {$i} - {$store->store_name}",
                            'description' => 'منتج تم إنشاؤه آلياً',
                            'price' => rand(100,1000)/10,
                            'is_available' => true,
                        ]);
                    }
                }

                if ($store->store_type === 'بقالة' && class_exists(\App\Models\Order::class)) {
                    \App\Models\Order::create([
                        'store_id' => $store->id,
                        'total_amount' => rand(500,2000)/10,
                        'delivery_fee' => 0,
                        'status' => 'قيد_الانتظار',
                        'payment_method_id' => null,
                        'payment_status' => 'بانتظار_الدفع',
                        'approval_flow' => 'support',
                        'delivery_address' => $store->address,
                        'customer_visible' => true,
                        'notes' => 'طلب تجريبي تم إنشاؤه آلياً',
                    ]);
                }
            }
        }

        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'تم إضافة المستخدم بنجاح');
    }

    
    public function show($id)
    {
        $user = User::with(['area', 'stores', 'uploadedDocuments', 'devices'])->findOrFail($id);
        $this->ensureSupportCanManage($user);
        
        $requiredDocs = RequiredDocument::where('user_role', $user->role)->get();
        
        $stats = [
            'stores_count' => $user->stores()->count(),
            'orders_count' => $user->orders()->count(),
            'documents_count' => $user->uploadedDocuments()->count(),
            'devices_count' => $user->devices()->count(),
        ];
        
        return view('admin.users.show', compact('user', 'requiredDocs', 'stats'));
    }

    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->ensureSupportCanManage($user);
        $areas = \App\Models\Area::all();
        
        return view('admin.users.edit', compact('user', 'areas'));
    }

    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $this->ensureSupportCanManage($user);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'grandfather_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:ذكر,أنثى',
            'birth_date' => 'required|date',
            'nationality' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone,' . $id,
            'email' => 'nullable|email|max:255|unique:users,email,' . $id,
            'address' => 'required|string',
            'id_card_type' => 'required|in:هوية_وطنية,جواز_سفر,بطاقة_عائلية',
            'id_number' => 'required|string|max:50|unique:users,id_number,' . $id,
            'issue_date' => 'required|date',
            'expiry_date' => 'required|date|after:issue_date',
            'place_of_issue' => 'required|string|max:255',
            'role' => 'required|in:مدير,دعم,مالك_محل',
            'owner_type' => 'required_if:role,مالك_محل|in:فرد,شركة',
            'area_id' => 'nullable|exists:areas,id',
            'password' => 'nullable|string|min:8',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('password');
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $data['full_name'] = trim("{$request->first_name} {$request->father_name} {$request->grandfather_name} {$request->last_name}");

        $user->update($data);

        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'تم تحديث بيانات المستخدم بنجاح');
    }

    
     // حذف مستخدم
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $this->ensureSupportCanManage($user);
        
        if ($user->stores()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف المستخدم لأنه يمتلك محلات');
        }
        
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }

    
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $this->ensureSupportCanManage($user);
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'تفعيل' : 'تعطيل';
        
        return redirect()->back()
            ->with('success', "تم {$status} الحساب بنجاح");
    }

    
     // الموافقة على طلب تسجيل مستخدم
     
    public function approveRegistration($id)
    {
        $user = User::findOrFail($id);
        $this->ensureSupportCanManage($user);
        $user->registration_status = 'موافق';
        $user->is_active = true;
        $user->save();

        try {
            ActivityLog::log(auth()->user(), 'user_registration_approved', "تمت الموافقة على تسجيل المستخدم #{$user->id}", 'user', $user->id, []);
        } catch (\Exception $e) {
        }

        // Notification::send($user, new RegistrationApprovedNotification());

        return redirect()->back()
            ->with('success', 'تم الموافقة على طلب التسجيل بنجاح');
    }

    
    public function rejectRegistration(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $user = User::findOrFail($id);
        $this->ensureSupportCanManage($user);
        $user->registration_status = 'مرفوض';
        $user->is_active = false;
        $user->save();

        // $user->rejection_reason = $request->rejection_reason;

        return redirect()->back()
            ->with('success', 'تم رفض طلب التسجيل');
    }

    
    public function uploadedDocuments($id)
    {
        $user = User::with('uploadedDocuments.requiredDocument')->findOrFail($id);
        $this->ensureSupportCanManage($user);
        
        return view('admin.users.documents', compact('user'));
    }

    
     // الموافقة على مستند
     
    public function verifyDocument(Request $request, $documentId)
    {
        $document = UserUploadedDocument::findOrFail($documentId);
        $this->ensureSupportCanManage($document->user);
        
        $document->verification_status = 'موافق';
        $document->verified_by = auth()->id();
        $document->verified_at = now();
        $document->save();

        $user = $document->user;
        $requiredDocs = RequiredDocument::where('user_role', $user->role)->get();
        $allVerified = true;
        
        foreach ($requiredDocs as $requiredDoc) {
            $uploaded = $user->uploadedDocuments()
                ->where('document_type', $requiredDoc->document_type)
                ->where('verification_status', 'موافق')
                ->exists();
                
            if (!$uploaded) {
                $allVerified = false;
                break;
            }
        }
        
        if ($allVerified && $user->registration_status == 'بانتظار_الوثائق') {
            $user->registration_status = 'قيد_المراجعة';
            $user->save();
        }

        try {
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'تمت الموافقة على مستندك',
                'body' => 'تمت الموافقة على المستند: ' . ($document->document_name ?? $document->document_type),
                'data' => ['document_id' => $document->id],
                'is_read' => false,
            ]);
        } catch (\Exception $e) {
        }

        return redirect()->back()
            ->with('success', 'تم التحقق من المستند بنجاح');
    }

    
    public function rejectDocument(Request $request, $documentId)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $document = UserUploadedDocument::findOrFail($documentId);
        $this->ensureSupportCanManage($document->user);
        
        $document->verification_status = 'مرفوض';
        $document->rejection_reason = $request->rejection_reason;
        $document->verified_by = auth()->id();
        $document->verified_at = now();
        $document->save();

        try {
            $user = $document->user;
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'تم رفض مستندك',
                'body' => 'تم رفض المستند: ' . ($document->document_name ?? $document->document_type) . '. السبب: ' . $request->rejection_reason,
                'data' => ['document_id' => $document->id],
                'is_read' => false,
            ]);
        } catch (\Exception $e) {
        }

        return redirect()->back()
            ->with('success', 'تم رفض المستند');
    }

    
     // عرض أجهزة المستخدم
    
    public function userDevices($id)
    {
        $user = User::with('devices')->findOrFail($id);
        $this->ensureSupportCanManage($user);
        
        return view('admin.users.devices', compact('user'));
    }

    
     // الموافقة على جهاز
     
    public function approveDevice($deviceId)
    {
        $device = UserDevice::findOrFail($deviceId);
        $this->ensureSupportCanManage($device->user);
        
        $device->is_approved = true;
        $device->approved_by = auth()->id();
        $device->approved_at = now();
        $device->save();

        
        try {
            \App\Models\ActivityLog::log(auth()->user(), 'device_approved', "تمت الموافقة على الجهاز {$device->device_id} للمستخدم #{$device->user_id}", 'device', $device->id, ['device_id' => $device->device_id, 'user_id' => $device->user_id]);
        } catch (\Exception $e) {
            // ignore
        }

        return redirect()->back()
            ->with('success', 'تمت الموافقة على الجهاز');
    }

    public function blockDevice($deviceId)
    {
        $device = UserDevice::findOrFail($deviceId);
        $this->ensureSupportCanManage($device->user);
        
        $device->is_approved = false;
        $device->save();

        try {
            \App\Models\ActivityLog::log(auth()->user(), 'device_blocked', "تم حظر الجهاز {$device->device_id} للمستخدم #{$device->user_id}", 'device', $device->id, ['device_id' => $device->device_id, 'user_id' => $device->user_id]);
        } catch (\Exception $e) {
        }

        return redirect()->back()
            ->with('success', 'تم حظر الجهاز');
    }

    
    protected function ensureSupportCanManage(User $target)
    {
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            if ($me->area_id !== $target->area_id) {
                abort(403, 'غير مصرح');
            }
            if ($target->role !== 'مالك_محل') {
                abort(403, 'غير مصرح');
            }
        }
    }

}