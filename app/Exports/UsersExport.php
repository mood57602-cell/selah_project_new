<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    public function collection()
    {
        return $this->users;
    }

    public function headings(): array
    {
        return [
            'ID',
            'الاسم الكامل',
            'رقم الهاتف',
            'البريد الإلكتروني',
            'الدور',
            'حالة التسجيل',
            'الحالة',
            'تاريخ التسجيل',
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->full_name,
            $user->phone,
            $user->email ?? '—',
            $this->getRoleName($user->role),
            $this->getRegistrationStatus($user->registration_status),
            $user->is_active ? 'نشط' : 'غير نشط',
            $user->created_at->format('Y-m-d H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    private function getRoleName($role)
    {
        $roles = [
            'مدير' => 'مدير',
            'دعم' => 'فريق دعم',
            'مالك_محل' => 'مالك محل',
        ];
        return $roles[$role] ?? $role;
    }

    private function getRegistrationStatus($status)
    {
        $statuses = [
            'بانتظار_الوثائق' => 'بانتظار الوثائق',
            'قيد_المراجعة' => 'قيد المراجعة',
            'موافق' => 'موافق',
            'مرفوض' => 'مرفوض',
        ];
        return $statuses[$status] ?? $status;
    }
}