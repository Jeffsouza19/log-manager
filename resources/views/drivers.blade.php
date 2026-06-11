@extends('layout.app')

@section('content')
<div class=" mx-auto pt-4 px-4 bg-gray-100">
    <div>
        <div class="mb-4">
            <h4 class="text-xl font-semibold">Motoristas</h4>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="flex justify-center mt-4">
                {{ $drivers->links('components.paginate', ['paginator' => $drivers]) }}
            </div>
            <div class="min-w-full p-5">
                <table class="min-w-full table-auto">
                    <thead class="border-t border-gray-200 ">
                    <tr>
                        <th colspan="5" class="px-6 py-4 text-left text-xs font-medium text-gray-800 uppercase tracking-wider">Nome do Motorista</th>
                        <th colspan="3" class="px-6 py-4 text-center text-xs font-medium text-gray-800 uppercase tracking-wider">Pedidos</th>
                        <th colspan="3" class="px-6 py-4 text-center text-xs font-medium text-gray-800 uppercase tracking-wider">Entregas</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($drivers as $driver)
                        <tr class="bg-{{ $driver->color }}">
                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" style="width: 50%">{{ $driver->name }}</td>
                            <td colspan="3" class=" whitespace-nowrap text-center text-sm text-blue-600 underline">
                                <span class="cursor-pointer px-6">{{ $driver->orders_count }}</span>
                            </td>
                            <td colspan="3" class=" whitespace-nowrap text-center text-sm text-blue-600 underline">
                                <span class="cursor-pointer px-6">{{ $driver->delivered_orders_count }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-6 py-4 text-center text-sm text-gray-500">Nenhum motorista encontrado.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
