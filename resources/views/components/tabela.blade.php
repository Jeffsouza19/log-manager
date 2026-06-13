@props(['drivers'])

<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="px-6 py-2">
        {{ $drivers->appends(request()->query())->links('components.paginate', ['paginator' => $drivers]) }}
    </div>
    <div class="min-w-full px-5 pb-5">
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
                        <span class="cursor-pointer px-6" onclick="openOrdersModal({{ $driver->id }}, `{{ $driver->name }}`)">{{ $driver->orders_count }}</span>
                    </td>
                    <td colspan="3" class=" whitespace-nowrap text-center text-sm text-blue-600 underline">
                        <span class="cursor-pointer px-6" onclick="openOrdersModal({{ $driver->id }}, `{{ $driver->name }}`, 'delivered')">{{ $driver->delivered_orders_count }}</span>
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
