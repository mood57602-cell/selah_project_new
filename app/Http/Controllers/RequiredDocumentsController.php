<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RequiredDocument;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RequiredDocumentsController extends Controller
{
    /**
     * عرض قائمة المستندات المطلوبة
     */
    public function index()
    {
        $documents = RequiredDocument::orderBy('user_role')
                                      ->orderBy('document_name')
                                      ->paginate(15);
        
        return view('admin.required-documents.index', compact('documents'));
    }

    /**
     * عرض نموذج إضافة مستند مطلوب جديد
     */
    public function create()
    {
        return view('admin.required-documents.create');
    }

    /**
     * تخزين مستند مطلوب جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_role' => 'required|in:مالك_محل',
            'document_type' => 'required|string|max:255|unique:required_documents,document_type',
            'document_name' => 'required|string|max:255',
            'is_required' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $document = RequiredDocument::create([
            'user_role' => $request->user_role,
            'document_type' => $request->document_type,
            'document_name' => $request->document_name,
            'is_required' => $request->has('is_required'),
        ]);

        ActivityLog::log(auth()->user(), 'required_document_created', "تم إضافة مستند مطلوب جديد #{$document->id} - {$document->document_name}", 'required_document', $document->id);

        return redirect()->route('admin.required-documents.index')
            ->with('success', 'تم إضافة المستند المطلوب بنجاح');
    }

    /**
     * عرض تفاصيل المستند المطلوب
     */
    public function show($id)
    {
        $document = RequiredDocument::with('uploadedDocuments')->findOrFail($id);
        
        $stats = [
            'total_uploaded' => $document->uploadedDocuments()->count(),
            'pending' => $document->uploadedDocuments()->where('verification_status', 'بانتظار')->count(),
            'approved' => $document->uploadedDocuments()->where('verification_status', 'موافق')->count(),
            'rejected' => $document->uploadedDocuments()->where('verification_status', 'مرفوض')->count(),
        ];
        
        return view('admin.required-documents.show', compact('document', 'stats'));
    }

    /**
     * عرض نموذج تعديل المستند المطلوب
     */
    public function edit($id)
    {
        $document = RequiredDocument::findOrFail($id);
        return view('admin.required-documents.edit', compact('document'));
    }

    /**
     * تحديث المستند المطلوب
     */
    public function update(Request $request, $id)
    {
        $document = RequiredDocument::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'user_role' => 'required|in:مالك_محل',
            'document_type' => 'required|string|max:255|unique:required_documents,document_type,' . $id,
            'document_name' => 'required|string|max:255',
            'is_required' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $document->update([
            'user_role' => $request->user_role,
            'document_type' => $request->document_type,
            'document_name' => $request->document_name,
            'is_required' => $request->has('is_required'),
        ]);

        ActivityLog::log(auth()->user(), 'required_document_updated', "تم تحديث المستند المطلوب #{$document->id} - {$document->document_name}", 'required_document', $document->id);

        return redirect()->route('admin.required-documents.index')
            ->with('success', 'تم تحديث المستند المطلوب بنجاح');
    }

    /**
     * حذف المستند المطلوب
     */
    public function destroy($id)
    {
        $document = RequiredDocument::findOrFail($id);
        
        if ($document->uploadedDocuments()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف هذا المستند لوجود مستندات مرفوعة مرتبطة به');
        }
        
        $documentName = $document->document_name;
        $document->delete();

        ActivityLog::log(auth()->user(), 'required_document_deleted', "تم حذف المستند المطلوب #{$document->id} - {$documentName}", 'required_document', $document->id);

        return redirect()->route('admin.required-documents.index')
            ->with('success', 'تم حذف المستند المطلوب بنجاح');
    }

    /**
     * الحصول على المستندات المطلوبة لدور معين (API)
     */
    public function getForRole($role)
    {
        $documents = RequiredDocument::where('user_role', $role)->get();
        
        return response()->json($documents);
    }
}