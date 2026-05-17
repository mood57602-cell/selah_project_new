<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTeam;
use App\Models\User;
use App\Models\Area;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SupportTeamController extends Controller
{
    /**
     * عرض قائمة فرق الدعم
     */
    public function index(Request $request)
    {
        $query = SupportTeam::with(['user', 'area']);

        // فلترة
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('father_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('area_id')) {
            $query->where('area_id', $request->area_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereHas('user', fn($q) => $q->where('is_active', true));
            } elseif ($request->status === 'inactive') {
                $query->whereHas('user', fn($q) => $q->where('is_active', false));
            }
        }

        // الترتيب
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'name_asc':
            case 'name_desc':
                $direction = $request->sort === 'name_asc' ? 'asc' : 'desc';
                $query->join('users', 'users.id', '=', 'support_teams.user_id')
                      ->select('support_teams.*')
                      ->orderBy(DB::raw("CONCAT(users.first_name,' ',users.father_name,' ',users.last_name)"), $direction);
                break;
            default:
                $query->latest();
                break;
        }

        $teams = $query->paginate($request->get('per_page', 15));

        // إضافة حالة النشاط لكل مستخدم
        foreach ($teams as $team) {
            if ($team->user) {
                $team->user->is_online = $this->isUserOnline($team->user);
            }
        }

        $activeCount = SupportTeam::whereHas('user', fn($q) => $q->where('is_active', true))->count();
        $inactiveCount = SupportTeam::whereHas('user', fn($q) => $q->where('is_active', false))->count();
        $areasCount = SupportTeam::distinct('area_id')->count('area_id');

        $areas = Area::all();

        return view('admin.support_teams.index', compact(
            'teams',
            'areas',
            'activeCount',
            'inactiveCount',
            'areasCount'
        ));
    }

    /**
     * عرض نموذج إضافة موظف دعم جديد
     */
    public function create()
    {
        $areas = Area::all();
        return view('admin.support_teams.create', compact('areas'));
    }

    /**
     * تخزين موظف دعم جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:8',
            'area_id' => 'required|exists:areas,id',
            'gender' => 'nullable|in:ذكر,أنثى',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:255',
            'id_card_type' => 'nullable|in:هوية_وطنية,جواز_سفر,بطاقة_عائلية',
            'id_number' => 'nullable|string|unique:users,id_number',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'place_of_issue' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // إنشاء رقم هوية فريد للمستخدم
        do {
            $idNumber = 'SUP' . random_int(100000, 999999) . time();
        } while (User::where('id_number', $idNumber)->exists());

        $user = User::create([
            'first_name' => $request->first_name,
            'father_name' => $request->father_name,
            'grandfather_name' => $request->grandfather_name ?? '',
            'last_name' => $request->last_name,
            'gender' => $request->input('gender', 'ذكر'),
            'birth_date' => $request->input('birth_date', '1990-01-01'),
            'nationality' => $request->input('nationality', 'يمني'),
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'address' => $request->input('address', 'عنوان مكتب الدعم'),
            'id_card_type' => $request->input('id_card_type', 'هوية_وطنية'),
            'id_number' => $request->input('id_number', $idNumber),
            'issue_date' => $request->input('issue_date', '2020-01-01'),
            'expiry_date' => $request->input('expiry_date', '2030-01-01'),
            'place_of_issue' => $request->input('place_of_issue', 'صنعاء'),
            'role' => 'دعم',
            'area_id' => $request->area_id,
            'registration_status' => 'موافق',
            'is_active' => true,
        ]);

        $team = SupportTeam::create([
            'user_id' => $user->id,
            'area_id' => $request->area_id,
        ]);

        // تخزين الصلاحيات
        $permissions = $request->input('permissions', []);
        $dir = storage_path('app/support-permissions');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($dir . '/' . $user->id . '.json', json_encode($permissions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        ActivityLog::log(auth()->user(), 'support_team_created', "تم إضافة موظف دعم جديد #{$team->id} - {$user->full_name}", 'support_team', $team->id);

        return redirect()->route('admin.support-teams.index')
            ->with('success', 'تم إضافة موظف الدعم بنجاح');
    }

    /**
     * عرض تفاصيل موظف الدعم
     */
    public function show($id)
    {
        $team = SupportTeam::with(['user', 'area'])->findOrFail($id);
        
        // جمع النشاطات
        $activities = $this->gatherActivities($team);
        
        // الطلبات المعينة
        $assignedOrders = Order::where('support_team_id', $team->id)
            ->latest()
            ->limit(50)
            ->get();
            
        // الطلبات المعتمدة
        $approvedOrders = Order::where('support_approved_by', optional($team->user)->id)
            ->latest()
            ->limit(50)
            ->get();
        
        // سجل النشاطات (للمدير فقط)
        $activityLogs = null;
        $me = auth()->user();
        if ($me && $me->isAdmin()) {
            $userId = optional($team->user)->id;
            $activityLogs = ActivityLog::where(function($q) use ($userId, $team) {
                if ($userId) {
                    $q->where('actor_id', $userId);
                }
            })->orWhere('area_id', $team->area_id)
            ->latest()
            ->paginate(20);
        }

        return view('admin.support_teams.show', compact('team', 'activities', 'assignedOrders', 'approvedOrders', 'activityLogs'));
    }

    /**
     * عرض نموذج تعديل موظف الدعم
     */
    public function edit($id)
    {
        $team = SupportTeam::with('user')->findOrFail($id);
        $areas = Area::all();
        
        // جلب الصلاحيات الحالية
        $currentPermissions = [];
        if ($team->user) {
            $permPath = storage_path('app/support-permissions/' . $team->user->id . '.json');
            if (file_exists($permPath)) {
                $currentPermissions = json_decode(file_get_contents($permPath), true) ?? [];
            }
        }
        
        $activities = $this->gatherActivities($team);

        return view('admin.support_teams.edit', compact('team', 'areas', 'activities', 'currentPermissions'));
    }

    /**
     * تحديث بيانات موظف الدعم
     */
    public function update(Request $request, $id)
    {
        $team = SupportTeam::findOrFail($id);
        $user = $team->user;

        $validator = Validator::make($request->all(), [
            'area_id' => 'required|exists:areas,id',
            'gender' => 'nullable|in:ذكر,أنثى',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:255',
            'id_card_type' => 'nullable|in:هوية_وطنية,جواز_سفر,بطاقة_عائلية',
            'id_number' => 'nullable|string|unique:users,id_number,' . ($user->id ?? 'NULL'),
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'place_of_issue' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $team->area_id = $request->area_id;
        $team->save();

        if ($user) {
            $user->area_id = $request->area_id;
            $user->gender = $request->input('gender', $user->gender);
            if ($request->filled('birth_date')) $user->birth_date = $request->birth_date;
            if ($request->filled('nationality')) $user->nationality = $request->nationality;
            if ($request->filled('id_card_type')) $user->id_card_type = $request->id_card_type;
            if ($request->filled('id_number')) $user->id_number = $request->id_number;
            if ($request->filled('issue_date')) $user->issue_date = $request->issue_date;
            if ($request->filled('expiry_date')) $user->expiry_date = $request->expiry_date;
            if ($request->filled('place_of_issue')) $user->place_of_issue = $request->place_of_issue;
            if ($request->filled('address')) $user->address = $request->address;
            $user->save();
        }

        // تحديث الصلاحيات
        $permissions = $request->input('permissions', []);
        $dir = storage_path('app/support-permissions');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($dir . '/' . $user->id . '.json', json_encode($permissions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        ActivityLog::log(auth()->user(), 'support_team_updated', "تم تحديث بيانات موظف الدعم #{$team->id} - {$user->full_name}", 'support_team', $team->id);

        return redirect()->route('admin.support-teams.index')
            ->with('success', 'تم تحديث بيانات موظف الدعم بنجاح');
    }

    /**
     * حذف موظف الدعم
     */
    public function destroy($id)
    {
        $team = SupportTeam::findOrFail($id);
        $userName = optional($team->user)->full_name ?? 'غير معروف';
        
        if ($team->user) {
            $team->user->delete();
        }
        $team->delete();

        ActivityLog::log(auth()->user(), 'support_team_deleted', "تم حذف موظف الدعم #{$team->id} - {$userName}", 'support_team', $team->id);

        return redirect()->route('admin.support-teams.index')
            ->with('success', 'تم حذف موظف الدعم بنجاح');
    }

    /**
     * تبديل حالة موظف الدعم (تفعيل/تعطيل)
     */
    public function toggleStatus($id)
    {
        $team = SupportTeam::with('user')->findOrFail($id);
        
        if ($team->user) {
            $team->user->is_active = !$team->user->is_active;
            $team->user->save();
            
            $status = $team->user->is_active ? 'تفعيل' : 'تعطيل';
            
            ActivityLog::log(auth()->user(), 'support_team_toggled', "تم {$status} موظف الدعم #{$team->id} - {$team->user->full_name}", 'support_team', $team->id);
        }

        return redirect()->back()->with('success', 'تم تغيير حالة الموظف بنجاح');
    }

    /**
     * الحصول على حالة الاتصال لموظفي الدعم (API)
     */
    public function onlineStatus()
    {
        $teams = SupportTeam::with('user')->get();
        $users = $teams->map(function ($t) {
            if (!$t->user) return null;
            return [
                'id' => $t->user->id,
                'is_online' => $this->isUserOnline($t->user),
            ];
        })->filter()->values();

        return response()->json($users);
    }

    /**
     * تصدير بيانات فرق الدعم
     */
    public function export($type, Request $request)
    {
        $teams = SupportTeam::with('user', 'area')->get();

        $filename = 'support-teams-' . date('YmdHis') . '.' . ($type === 'pdf' ? 'pdf' : 'csv');

        $callback = function() use ($teams) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'الاسم', 'البريد الإلكتروني', 'رقم الهاتف', 'المنطقة', 'الحالة']);
            foreach ($teams as $t) {
                $user = $t->user;
                fputcsv($out, [
                    $t->id,
                    optional($user)->full_name ?? '',
                    optional($user)->email ?? '',
                    optional($user)->phone ?? '',
                    optional($t->area)->name ?? '',
                    optional($user)->is_active ? 'نشط' : 'غير نشط',
                ]);
            }
            fclose($out);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * جمع نشاطات موظف الدعم
     */
    protected function gatherActivities(SupportTeam $team)
    {
        $activities = [];
        $userId = optional($team->user)->id;

        if ($userId) {
            // الطلبات المعينة
            $assigned = Order::where('support_team_id', $team->id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
            foreach ($assigned as $o) {
                $activities[] = [
                    'action' => "تم تعيين الطلب #{$o->id}",
                    'time' => $o->created_at->diffForHumans(),
                    'user' => 'نظام',
                    'description' => "تم تعيين الطلب إلى فريق الدعم",
                ];
            }

            // الطلبات المعتمدة
            $approved = Order::where('support_approved_by', $userId)
                ->orderBy('updated_at', 'desc')
                ->limit(20)
                ->get();
            foreach ($approved as $o) {
                $time = $o->support_approved_at
                    ? $o->support_approved_at->diffForHumans()
                    : $o->updated_at->diffForHumans();
                $activities[] = [
                    'action' => "وافق على الطلب #{$o->id}",
                    'time' => $time,
                    'user' => optional($team->user)->full_name,
                    'description' => "تمت الموافقة على الطلب",
                ];
            }
        }

        return collect($activities)
            ->sortByDesc('time')
            ->values()
            ->all();
    }

    /**
     * التحقق من كون المستخدم متصلاً
     */
    protected function isUserOnline($user)
    {
        if (!$user || !$user->last_activity) return false;
        return $user->last_activity->diffInMinutes(now()) < 5;
    }
}