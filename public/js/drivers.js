function toggleActionButtons() {
    const container = document.getElementById('edit-actions-container');
    if (!container) return;
    const hasEdits = document.querySelectorAll('input[id^="address-input-"]').length > 0;
    if (hasEdits) {
        container.classList.remove('hidden');
    } else {
        container.classList.add('hidden');
    }
}

function openOrdersModal(driverId, driverName, status = null) {
    const modal = document.getElementById('orders-modal');
    modal.classList.remove('hidden');

    const modalTitle = document.getElementById('orders-modal-title');
    if (modalTitle) {
        modalTitle.innerText = status === 'delivered' ? 'Entregas' : 'Pedidos';
    }

    const container = document.getElementById('orders-container');
    container.innerHTML = '<div class="text-center py-8 text-gray-500 animate-pulse">Carregando pedidos...</div>';

    const urlParams = new URLSearchParams();
    urlParams.set('page', 1);
    urlParams.set('per_page', 10);
    if (status) {
        urlParams.set('status', status);
    }
    const url = `/drivers/${driverId}/orders?${urlParams.toString()}`;

    fetchOrders(url);
}

function fetchOrders(url) {
    const container = document.getElementById('orders-container');

    fetch(url)
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            container.dataset.url = url;
            toggleActionButtons();
        })
        .catch(error => {
            console.error('Error fetching orders:', error);
            container.innerHTML = '<div class="text-center py-8 text-red-500">Erro ao carregar pedidos.</div>';
        });
}

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('orders-modal');
    if (!modal) return;

    modal.addEventListener('click', function(e) {
        const container = document.getElementById('orders-container');
        const link = e.target.closest('a');
        if (link && container.contains(link)) {
            e.preventDefault();
            fetchOrders(link.href);
        }
    });

    modal.addEventListener('change', function(e) {
        const container = document.getElementById('orders-container');
        // Ignorar o select de status, que já tem seu próprio onchange handler
        if (e.target.matches('select') && container.contains(e.target) && !e.target.hasAttribute('onchange')) {
            const value = e.target.value;
            const url = new URL(container.dataset.url, window.location.origin);
            url.searchParams.set('per_page', value);
            url.searchParams.set('page', 1);
            fetchOrders(url.href);
        }
    });
});

function enableEditAddress(orderId) {
    const container = document.getElementById(`address-container-${orderId}`);
    const currentAddress = document.getElementById(`address-text-${orderId}`).innerText;

    container.innerHTML = `
        <input type="text" id="address-input-${orderId}" value="${currentAddress}"
            data-original-address="${currentAddress}"
            class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
        >
    `;

    const input = document.getElementById(`address-input-${orderId}`);
    input.focus();
    toggleActionButtons();
}

function saveAllEdits() {
    const inputs = document.querySelectorAll('input[id^="address-input-"]');
    const promises = [];

    inputs.forEach(input => {
        const orderId = input.id.replace('address-input-', '');
        const newAddress = input.value;
        const originalAddress = input.getAttribute('data-original-address');

        if (newAddress !== originalAddress) {
            const p = fetch(`/orders/${orderId}`, {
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
                if(container) {
                    container.innerHTML = `
                        <span class="truncate max-w-xs" id="address-text-${orderId}">${newAddress}</span>
                        <button onclick="enableEditAddress(${orderId})" class="ml-2 text-blue-400 hover:text-blue-600 transition-colors" id="edit-button-${orderId}">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                    `;
                }
            });
            promises.push(p);
        } else {
            cancelEditAddress(orderId);
        }
    });

    if (promises.length > 0) {
        const btn = document.getElementById('btn-save-edits');
        if (btn) {
            const originalText = btn.innerText;
            btn.innerText = 'Salvando...';
            btn.disabled = true;

            Promise.all(promises)
            .then(() => {
                // Concluído
            })
            .catch(error => {
                console.error('Error updating addresses:', error);
                alert('Erro ao atualizar alguns endereços.');
            })
            .finally(() => {
                btn.innerText = originalText;
                btn.disabled = false;
                toggleActionButtons();
            });
        }
    }
}

function cancelAllEdits() {
    const inputs = document.querySelectorAll('input[id^="address-input-"]');
    inputs.forEach(input => {
        const orderId = input.id.replace('address-input-', '');
        cancelEditAddress(orderId);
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
        toggleActionButtons();
    }
}

window.hasStatusChanges = false;

function updateOrderStatus(orderId, status) {
    // Obter data no timezone local formatada como YYYY-MM-DD HH:mm:ss
    const now = new Date();
    const pad = (n) => n.toString().padStart(2, '0');
    const deliveredAt = status === 'Entregue' 
        ? `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`
        : null;
    
    fetch(`/orders/${orderId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({ delivered_at: deliveredAt })
    })
    .then(response => {
        if(response.ok) {
            window.hasStatusChanges = true;
        } else {
            alert('Erro ao atualizar o status do pedido.');
        }
    })
    .catch(error => {
        console.error('Error updating status:', error);
        alert('Erro ao atualizar o status do pedido.');
    });
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.add('hidden');
    }
    if (id === 'orders-modal' && window.hasStatusChanges) {
        window.location.reload();
    }
}

function toggleDropdown(orderId) {
    const menu = document.getElementById(`status-menu-${orderId}`);
    document.querySelectorAll('[id^="status-menu-"]').forEach(el => {
        if (el.id !== `status-menu-${orderId}`) el.classList.add('hidden');
    });
    menu.classList.toggle('hidden');
}

document.addEventListener('click', function(event) {
    const isDropdownButton = event.target.closest('[onclick^="toggleDropdown"]');
    if (!isDropdownButton) {
        document.querySelectorAll('[id^="status-menu-"]').forEach(el => {
            el.classList.add('hidden');
        });
    }
});

function selectStatus(orderId, status) {
    document.getElementById(`status-menu-${orderId}`).classList.add('hidden');
    const label = document.getElementById(`status-label-${orderId}`);
    
    if (label.innerText !== status) {
        label.innerText = status;
        updateOrderStatus(orderId, status);
        
        const menu = document.getElementById(`status-menu-${orderId}`);
        const buttons = menu.querySelectorAll('button');
        buttons.forEach(btn => {
            if (btn.innerText.trim() === status) {
                btn.className = 'block w-full text-left px-4 py-2 text-sm hover:bg-blue-800 hover:text-white bg-blue-800 text-white';
            } else {
                btn.className = 'block w-full text-left px-4 py-2 text-sm hover:bg-blue-800 hover:text-white text-gray-700';
            }
        });
    }
}
