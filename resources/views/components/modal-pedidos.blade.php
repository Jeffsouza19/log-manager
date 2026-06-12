@props(['orders'])

<div id="orders-modal" class="fixed w-screen h-screen inset-0 z-50 hidden overflow-y-auto top-0 border-gray-500">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                        Pedidos
                    </h3>
                    <button onclick="closeOrdersModal()" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div id="modal-pagination-info" class="flex items-center gap-4 mb-4 text-sm text-gray-500">
                    <!-- Pagination info will be inserted here -->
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
                            <!-- Orders will be inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        function openOrdersModal(driverId, driverName) {
            const modal = document.getElementById('orders-modal');
            modal.classList.remove('hidden');
            document.getElementById('modal-orders-body').innerHTML = '';
            document.getElementById('modal-pagination-info').innerHTML = '';
            fetchOrders(driverId);
        }

        function closeOrdersModal() {
            const modal = document.getElementById('orders-modal');
            modal.classList.add('hidden');
        }

        function fetchOrders(driverId, page = 1, perPage = 10) {
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('page', page);
            urlParams.set('per_page', perPage);

            const modalBody = document.getElementById('modal-orders-body');
            modalBody.innerHTML = '<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 font-medium animate-pulse">Carregando pedidos...</td></tr>';

            fetch(`/drivers/${driverId}/orders?${urlParams.toString()}`)
                .then(response => response.json())
                .then(data => {
                    renderOrders(data, driverId);
                })
                .catch(error => {
                    console.error('Error fetching orders:', error);
                    modalBody.innerHTML = '<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-red-500">Erro ao carregar pedidos.</td></tr>';
                });
        }

        function renderOrders(data, driverId) {
            const body = document.getElementById('modal-orders-body');
            const paginationInfo = document.getElementById('modal-pagination-info');

            body.innerHTML = '';

            if (!data.data || data.data.length === 0) {
                body.innerHTML = '<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Nenhum pedido encontrado para o período selecionado.</td></tr>';
                paginationInfo.innerHTML = '';
                return;
            }

            data.data.forEach((order, index) => {
                const status = order.delivered_at ? 'Entregue' : 'Pendente';
                const rowClass = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';

                body.innerHTML += `
                    <tr class="${rowClass}" id="order-row-${order.id}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">${order.code}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex items-center" id="address-container-${order.id}">
                                <span class="truncate max-w-xs" id="address-text-${order.id}">${order.address}</span>
                                <button onclick="enableEditAddress(${order.id})" class="ml-2 text-blue-400 hover:text-blue-600 transition-colors" id="edit-button-${order.id}">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center text-gray-600 cursor-pointer group">
                                <span class="group-hover:text-blue-600 transition-colors">${status}</span>
                                <svg class="ml-1 h-3 w-3 text-blue-500 group-hover:text-blue-700 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </td>
                    </tr>
                `;
            });

            paginationInfo.innerHTML = `
                <div class="flex items-center justify-between w-full border-b border-gray-100 pb-4 mt-2">
                    <div class="flex items-center gap-4">
                        <span class="text-gray-500 font-medium">${data.from || 0}-${data.to || 0} de ${data.total}</span>
                        <div class="relative">
                            <select onchange="fetchOrders(${driverId}, 1, this.value)" class="appearance-none border border-gray-200 rounded-md pl-3 pr-8 py-1.5 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 cursor-pointer bg-white">
                                <option value="10" ${data.per_page == 10 ? 'selected' : ''}>10</option>
                                <option value="20" ${data.per_page == 20 ? 'selected' : ''}>20</option>
                                <option value="50" ${data.per_page == 50 ? 'selected' : ''}>50</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <button onclick="fetchOrders(${driverId}, ${data.current_page - 1}, ${data.per_page})" ${data.current_page === 1 ? 'disabled' : ''} class="p-1.5 text-gray-400 hover:text-blue-600 disabled:opacity-30 disabled:hover:text-gray-400 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <div class="flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 rounded-md font-bold text-sm shadow-sm">
                            ${data.current_page}
                        </div>
                        <button onclick="fetchOrders(${driverId}, ${data.current_page + 1}, ${data.per_page})" ${data.current_page === data.last_page ? 'disabled' : ''} class="p-1.5 text-gray-400 hover:text-blue-600 disabled:opacity-30 disabled:hover:text-gray-400 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>
                </div>
            `;
        }

        function enableEditAddress(orderId) {
            const container = document.getElementById(`address-container-${orderId}`);
            const currentAddress = document.getElementById(`address-text-${orderId}`).innerText;

            container.innerHTML = `
                <input type="text" id="address-input-${orderId}" value="${currentAddress}"
                    data-original-address="${currentAddress}"
                    class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                    onkeydown="handleAddressKeydown(event, ${orderId})"
                >
            `;

            const input = document.getElementById(`address-input-${orderId}`);
            input.focus();
        }

        function handleAddressKeydown(event, orderId) {
            if (event.key === 'Enter') {
                saveAddress(orderId);
            } else if (event.key === 'Escape') {
                cancelEditAddress(orderId);
            }
        }

        function saveAddress(orderId) {
            const input = document.getElementById(`address-input-${orderId}`);
            const newAddress = input.value;

            fetch(`/orders/${orderId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ address: newAddress })
            })
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById(`address-container-${orderId}`);
                container.innerHTML = `
                    <span class="truncate max-w-xs" id="address-text-${orderId}">${newAddress}</span>
                    <button onclick="enableEditAddress(${orderId})" class="ml-2 text-blue-400 hover:text-blue-600 transition-colors" id="edit-button-${orderId}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </button>
                `;
            })
            .catch(error => {
                console.error('Error updating address:', error);
                alert('Erro ao atualizar o endereço.');
            });
        }

        function cancelEditAddress(orderId) {
            const container = document.getElementById(`address-container-${orderId}`);
            const input = document.getElementById(`address-input-${orderId}`);
            
            if (input) {
                const originalAddress = input.getAttribute('data-original-address');
                container.innerHTML = `
                    <span class="truncate max-w-xs" id="address-text-${orderId}">${originalAddress}</span>
                    <button onclick="enableEditAddress(${orderId})" class="ml-2 text-blue-400 hover:text-blue-600 transition-colors" id="edit-button-${orderId}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </button>
                `;
            }
        }
    </script>
    @endpush
@endonce
