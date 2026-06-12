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

<x-modal-pedidos />
@endsection
