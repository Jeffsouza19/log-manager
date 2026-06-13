<div id="modal-pagination-info" class="flex items-center gap-4 mb-4 text-sm text-gray-500">
    @include('components.paginate', ['paginator' => $orders, 'ajaxTarget' => true])
</div>

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código do Pedido</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Endereço</th>
                @if(request('status') === 'delivered')
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data de Entrega</th>
                @else
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                @endif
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
                    @if(request('status') === 'delivered')
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $order->delivered_at ? \Carbon\Carbon::parse($order->delivered_at)->format('d/m/Y H:i') : '-' }}
                        </td>
                    @else
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="relative inline-block text-left" id="status-dropdown-{{ $order->id }}">
                                <div>
                                    <button type="button" onclick="toggleDropdown({{ $order->id }})" class="flex items-center text-gray-700 focus:outline-none group">
                                        <span id="status-label-{{ $order->id }}" class="mr-2">{{ $status }}</span>
                                        <svg class="h-4 w-4 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>

                                <div id="status-menu-{{ $order->id }}" class="origin-top-left absolute -right-[38px] mt-2 w-40 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden z-10">
                                    <div class="border border-gray-500 rounded-md" role="menu" aria-orientation="vertical">
                                        <button onclick="selectStatus({{ $order->id }}, 'Entregue')" class="block w-full text-left px-2 py-3 text-sm hover:bg-blue-900 hover:text-white {{ $status == 'Entregue' ? 'bg-blue-800 text-white' : 'text-gray-700' }}" role="menuitem">
                                            Entregue
                                        </button>
                                        <button onclick="selectStatus({{ $order->id }}, 'Pendente')" class="block w-full text-left px-2 py-3 text-sm hover:bg-blue-900 hover:text-white {{ $status == 'Pendente' ? 'bg-blue-800 text-white' : 'text-gray-700' }}" role="menuitem">
                                            Pendente
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Nenhum pedido encontrado para o período selecionado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
