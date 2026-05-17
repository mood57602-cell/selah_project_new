<?php

namespace App\Exports;

use App\Models\Store;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StoresExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $stores;

    public function __construct($stores)
    {
        $this->stores = $stores;
    }

    public function collection()
    {
        return $this->stores;
    }

    public function headings(): array
    {
        return [
            'ID',
            'اسم المحل',
            'النوع',
            'المالك',
            'رقم هاتف المالك',
            'المنطقة',
            'العنوان',
            'حالة الموافقة',
            'عدد المنتجات',
            'عدد الطلبات',
            'إجمالي المبيعات',
            'تاريخ التسجيل',
        ];
    }

    public function map($store): array
    {
        return [
            $store->id,
            $store->store_name,
            $store->store_type == 'تاجر' ? 'تاجر' : 'بقالة',
            $store->owner->full_name ?? '—',
            $store->owner->phone ?? '—',
            $store->area->name ?? '—',
            $store->address,
            $store->is_approved ? 'موافق' : 'في انتظار',
            $store->products_count ?? $store->products()->count(),
            $store->orders_count ?? $store->orders()->count(),
            number_format($store->total_sales ?? 0, 2),
            $store->created_at->format('Y-m-d'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}