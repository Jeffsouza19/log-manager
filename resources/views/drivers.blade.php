@extends('layout.app')

@section('content')
<div class="mx-auto pt-4 px-4 bg-gray-100">
    <div>
        <div class="mb-4">
            <h4 class="text-xl font-semibold">Motoristas</h4>
        </div>

        <x-filtros />

        <x-tabela :drivers="$drivers" />

    </div>
</div>

<x-modal id="orders-modal" title="Pedidos">
    <div id="orders-container" data-url="" data-driver-id="" class="mb-4">
        <!-- orders_table.blade.php will be injected here -->
    </div>
    <div id="edit-actions-container" class="mt-6 flex justify-between border-t border-gray-200 pt-4 hidden">
        <button onclick="cancelAllEdits()" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
            Cancelar
        </button>
        <button id="btn-save-edits" onclick="saveAllEdits()" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-800 hover:bg-blue-900 focus:outline-none">
            Salvar Alterações
        </button>
    </div>
</x-modal>

@push('scripts')
<script src="{{ asset('js/drivers.js') }}"></script>
@endpush
@endsection
