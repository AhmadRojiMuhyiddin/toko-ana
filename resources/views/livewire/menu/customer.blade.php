<div>
    <x-slot name="header">Data Pelanggan</x-slot>

    <div class="flex justify-between mt-5">
        <div></div>
        <x-ui.button wire:click="toggleCrudModal('create', 'true')">Tambah Data</x-ui.button>
    </div>

    <x-ui.modal-form :title="$modalTitle" :modalMethod="$modalMethod">
        <x-form.input id="editing.nama_pelanggan" label="Nama Pelanggan" wire:model="editing.nama_pelanggan" />
        <x-form.input id="editing.kontak" label="Kontak Pelanggan" wire:model="editing.kontak" />
        <x-form.input id="editing.alamat" label="Alamat Pelanggan" wire:model="editing.alamat" />

    </x-ui.modal-form>

    <x-ui.table :columns="$columns" :rows="$rows" />
</div>
