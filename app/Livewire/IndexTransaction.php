<?php

namespace App\Livewire;

use App\Models\SalesInvoice;
use Livewire\Component;

class IndexTransaction extends Component
{
    public $id;

    public function mount($id)
    {
        $this->id = $id;

        SalesInvoice::where('id', $id)
            ->update([
                'status_bayar' => true
            ]);
    }

    public function render()
    {
        return view('livewire.index-transaction');
    }
}
