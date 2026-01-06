<?php

namespace App\Livewire\Menu;

use App\Livewire\BaseComponent;
use App\Models\SalesInvoice as ModelsSalesInvoice;

class SalesInvoice extends BaseComponent
{
    public function render()
    {
        $rows = ModelsSalesInvoice::with(['customer', 'warehouse', 'salesOrder', 'details'])
            ->orderBy('no_invoice', 'desc')
            ->paginate();

        $columns = [
            'no_invoice' => 'No Invoice',
            'salesOrder.no_so' => 'No SO',
            'customer.kode_pelanggan' => 'Kode Pelanggan',
            'warehouse.nama_gudang' => 'Gudang',
            'tanggal' => 'Tanggal',
            'total_harga' => 'Total Harga',
            'keterangan' => 'Keterangan',
            'status_bayar' => 'Status'
        ];

        $columnFormats = [
            'total_harga' => fn($row) => $this->format_rupiah($row->total_bayar),
            'status_bayar' => fn($row) => $row->status_bayar == 1 ? 'SUDAH BAYAR' : 'BELUM BAYAR',
        ];

        $cellClass = function ($row, $field) {
            $columnsWithClass = [
                'no_invoice',
                'salesOrder.no_so',
                'customer.kode_pelanggan',
                'tanggal',
                'warehouse.nama_gudang',
                'total_harga',
                'keterangan',
                'status_bayar',
            ];

            if (in_array($field, $columnsWithClass)) {
                return 'whitespace-nowrap';
            }
            return '';
        };

        $canDelete = fn($row) => false;
        $canEdit = fn($row) => false;

        return view('livewire.menu.sales-invoice', compact(
            'rows',
            'columns',
            'columnFormats',
            'cellClass',
            'canEdit',
            'canDelete'
        ));
    }
}
