<div class="">
    <div class="bg-white rounded-lg shadow-md p-6 w-full max-w-sm text-center">
        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-full bg-green-100">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h2 class="text-lg font-semibold text-gray-800">
            Transaksi Berhasil
        </h2>

        <p class="text-sm text-gray-600 mt-2">
            Data transaksi telah berhasil disimpan.
        </p>

        <div style="margin-top: 20px">
            <x-ui.button type="button" onclick="window.location.href='{{ url()->previous() ?? url('/') }}'">
                Kembali
            </x-ui.button>
        </div>
    </div>
</div>
