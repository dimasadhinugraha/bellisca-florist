<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    use Exportable;

    protected $status;
    protected $search;

    public function __construct($status = null, $search = null)
    {
        $this->status = $status;
        $this->search = $search;
    }

    public function query()
    {
        $query = Order::query()->orderBy('created_at', 'desc');

        if ($this->status) {
            $query->where('transaction_status', $this->status);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('order_id', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('buyer_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('buyer_email', 'LIKE', '%' . $this->search . '%');
            });
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ORDER ID',
            'TANGGAL',
            'WAKTU',
            'NAMA PEMBELI',
            'EMAIL PEMBELI',
            'NO. HP PEMBELI',
            'NAMA PENERIMA',
            'NO. HP PENERIMA',
            'ALAMAT PENERIMA',
            'ITEM PESANAN',
            'TOTAL HARGA',
            'STATUS BAYAR',
            'STATUS ORDER',
            'KURIR',
            'NO. RESI'
        ];
    }

    public function map($order): array
    {
        // Format items as a readable string
        $itemsText = collect($order->items)->map(function ($item) {
            return ($item['name'] ?? 'Produk') . " (x" . ($item['quantity'] ?? 1) . ")";
        })->implode(", ");

        return [
            $order->order_id,
            $order->transaction_time->format('d M Y'),
            $order->transaction_time->format('H:i'),
            $order->buyer_name,
            $order->buyer_email,
            $order->buyer_phone,
            $order->recipient_name,
            $order->recipient_phone,
            $order->recipient_address,
            $itemsText,
            $order->gross_amount,
            strtoupper($order->transaction_status),
            strtoupper($order->order_status),
            $order->courier ?? '-',
            $order->tracking_number ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:O1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '333333'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Borders for all cells with data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:O' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'DDDDDD'],
                ],
            ],
        ]);

        // Currency formatting for Gross Amount column (K)
        $sheet->getStyle('K2:K' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');

        return [];
    }
}
