<div id="modal-pagination-info" class="flex items-center gap-4 mb-4 text-sm text-gray-500">
    @include('components.paginate', ['paginator' => $orders, 'ajaxTarget' => true])
</div>

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código do Pedido</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Endereço</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            </tr>
        </thead>
        <tbody id="modal-orders-body" class="bg-white divide-y divide-gray-200">
            @forelse ($orders as $index => $order)
                @php
                    $status = $order->delivered_at ? 'Entregue' : 'Pendente';
                    $rowClass = $index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                @endphp
                <tr class="{{ $rowClass }}" id="order-row-{{ $order->id }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ $order->code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div class="flex items-center" id="address-container-{{ $order->id }}">
                            <span class="truncate max-w-xs" id="address-text-{{ $order->id }}">{{ $order->address }}</span>
                            <button onclick="enableEditAddress({{ $order->id }})" class="ml-2 text-blue-400 hover:text-blue-600 transition-colors" id="edit-button-{{ $order->id }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <div class="flex items-center text-gray-600 cursor-pointer group">
                            <span class="group-hover:text-blue-600 transition-colors">{{ $status }}</span>
                            <svg class="ml-1 h-3 w-3 text-blue-500 group-hover:text-blue-700 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Nenhum pedido encontrado para o período selecionado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
