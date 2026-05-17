<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    public function collection()
    {
        return $this->orders;
    }

    public function headings(): array
    {
        return [
            'رقم الطلب',
            'المتجر',
            'إجمالي المنتجات',
            'رسوم التوصيل',
            'الإجمالي الكلي',
            'طريقة الدفع',
            'حالة الطلب',
            'حالة الدفع',
            'تاريخ الطلب',
        ];
    }

    public function map($order): array
    {
        return [
            '#' . $order->id,
            $order->grocery->store_name ?? '—',
            number_format($order->total_amount, 2),
            number_format($order->delivery_fee, 2),
            number_format($order->total_amount + $order->delivery_fee, 2),
            $order->paymentMethod->name ?? '—',
            $this->getOrderStatus($order->status),
            $this->getPaymentStatus($order->payment_status),
            $order->created_at->format('Y-m-d H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    private function getOrderStatus($status)
    {
        $statuses = [
            'قيد_الانتظار' => 'قيد الانتظار',
            'قيد_المعالجة' => 'قيد المعالجة',
            'مكتمل' => 'مكتمل',
            'ملغي' => 'ملغي',
            'مرفوض' => 'مرفوض',
        ];
        return $statuses[$status] ?? $status;
    }

    private function getPaymentStatus($status)
    {
        $statuses = [
            'بانتظار_الدفع' => 'بانتظار الدفع',
            'مدفوع' => 'مدفوع',
            'فشل_الدفع' => 'فشل الدفع',
        ];
        return $statuses[$status] ?? $status;
    }
}