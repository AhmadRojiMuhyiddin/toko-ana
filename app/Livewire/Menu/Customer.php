<?php

namespace App\Livewire\Menu;

use App\Livewire\BaseComponent;
use App\Models\Customer as ModelsCustomer;

class Customer extends BaseComponent
{
    public $modalTitle = 'Form Pelanggan';

    protected array $permissionMap = [
        'save' => ['edit customer'],
        'edit' => ['edit customer'],
        'delete' => ['delete customer']
    ];

    public $editing =  [
        'id' => '',
        'kode_pelanggan' => '',
        'nama_pelanggan' => '',
        'kontak' => '',
        'alamat' => '',
        'customer_type' => ''
    ];

    public function rules()
    {
        return [
            'editing.nama_pelanggan' => 'required',
            'editing.kontak' => 'required',
            'editing.alamat' => 'required',
        ];
    }

    public function create()
    {
        $this->validate();

        $this->executeSave(function () {
            ModelsCustomer::create([
                'nama_pelanggan' => $this->editing['nama_pelanggan'],
                'kode_pelanggan' => ModelsCustomer::generateKodePelanggan(),
                'kontak' => $this->editing['kontak'],
                'alamat' => $this->editing['alamat'],
                'customer_type' => 'B2C',
            ]);
        });
    }

    public function edit($id)
    {
        $this->editRecord($id, [
            'model' => ModelsCustomer::class,
            'with' => [],
            'map' => function ($data) {
                return [
                    'id' => $data->id,
                    'nama_pelanggan' => $data->nama_pelanggan,
                    'kontak' => $data->kontak,
                    'alamat' => $data->alamat,
                ];
            }
        ]);
    }

    public function save()
    {
        $this->validate();

        $this->executeSave(function () {
            $customer = ModelsCustomer::findOrFail($this->editing['id']);

            $customer->update([
                'nama_pelanggan' => $this->editing['nama_pelanggan'],
                'kontak' => $this->editing['kontak'],
                'alamat' => $this->editing['alamat'],
                'customer_type' => 'B2C',
            ]);
        });
    }

    public function delete($id)
    {
        $this->executeDelete(function () use ($id) {
            $customer = ModelsCustomer::findOrFail($id);
            $customer->delete();
        });
    }

    public function render()
    {
        $rows = ModelsCustomer::paginate();

        $columns = [
            'kode_pelanggan' => 'Kode Pelanggan',
            'nama_pelanggan' => 'Nama Pelanggan',
            'kontak' => 'Kontak',
            'alamat' => 'alamat'
        ];

        return view('livewire.menu.customer', compact(
            'rows',
            'columns'
        ));
    }
}
