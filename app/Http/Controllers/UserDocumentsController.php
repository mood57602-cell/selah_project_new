<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserUploadedDocument;
use App\Models\RequiredDocument;
use App\Models\ActivityLog;
use App\Models\Notification;

class UserDocumentsController extends Controller
{
    /**
     * عرض قائمة المستندات المعلقة
     */
    public function index()
    {
        $docs = UserUploadedDocument::with(['user', 'requiredDocument'])
            ->where('verification_status', 'بانتظار')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.user_documents.index', compact('docs'));
    }

    /**
     * الموافقة على مستند معين
     */
    public function verify($id)
    {
        $doc = UserUploadedDocument::findOrFail($id);
        $doc->verification_status = 'موافق';
        $doc->verified_by = Auth::id();
        $doc->verified_at = now();
        $doc->rejection_reason = null;
        $doc->save();

        // التحقق من اكتمال جميع المستندات المطلوبة للمستخدم
        $user = $doc->user;
        $required = RequiredDocument::getRequiredForRole($user->role);
        $allApproved = true;
        
        foreach ($required as $r) {
            if (!$r->isUploadedByUser($user->id)) {
                $allApproved = false;
                break;
            }
        }
        
        if ($allApproved && $user->registration_status == 'بانتظار_الوثائق') {
            $user->registration_status = 'قيد_المراجعة';
            $user->save();
            
            // إشعار للمستخدم باكتمال المستندات
            Notification::create([
                'user_id' => $user->id,
                'title' => 'اكتملت مستنداتك',
                'body' => 'تم اكتمال جميع المستندات المطلوبة، جارٍ مراجعة طلب التسجيل الخاص بك',
                'data' => ['type' => 'documents_completed'],
                'is_read' => false,
            ]);
        }

        ActivityLog::log(auth()->user(), 'user_document_verified', "تم قبول المستند #{$doc->id} للمستخدم #{$user->id}", 'user_document', $doc->id);

        return back()->with('success', 'تم قبول الوثيقة بنجاح');
    }

    /**
     * رفض مستند معين
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string',
        ]);

        $doc = UserUploadedDocument::findOrFail($id);
        $doc->verification_status = 'مرفوض';
        $doc->rejection_reason = $request->input('reason');
        $doc->verified_by = Auth::id();
        $doc->verified_at = now();
        $doc->save();

        // إشعار للمستخدم بسبب الرفض
        Notification::create([
            'user_id' => $doc->user_id,
            'title' => 'تم رفض مستندك',
            'body' => 'تم رفض المستند: ' . ($doc->document_name ?? $doc->document_type) . '. السبب: ' . $request->reason,
            'data' => ['document_id' => $doc->id, 'type' => 'document_rejected'],
            'is_read' => false,
        ]);

        ActivityLog::log(auth()->user(), 'user_document_rejected', "تم رفض المستند #{$doc->id} للمستخدم #{$doc->user_id}. السبب: {$request->reason}", 'user_document', $doc->id);

        return back()->with('success', 'تم رفض الوثيقة بنجاح');
    }

    /**
     * عرض جميع مستندات مستخدم معين
     */
    public function getUserDocuments($userId)
    {
        $docs = UserUploadedDocument::with(['requiredDocument', 'verifiedBy'])
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->paginate(20);
                
        return view('admin.user_documents.user_docs', compact('docs', 'userId'));
    }

    /**
     * حذف مستند مرفوع
     */
    public function destroy($id)
    {
        $doc = UserUploadedDocument::findOrFail($id);
        $userId = $doc->user_id;
        
        // حذف الصورة من التخزين
        if ($doc->document_image_url && !str_starts_with($doc->document_image_url, 'http')) {
            $path = str_replace('/storage/', '', $doc->document_image_url);
            \Storage::disk('public')->delete($path);
        }
        
        $doc->delete();
        
        ActivityLog::log(auth()->user(), 'user_document_deleted', "تم حذف المستند #{$doc->id} للمستخدم #{$userId}", 'user_document', $doc->id);
        
        return redirect()->back()->with('success', 'تم حذف المستند بنجاح');
    }
}