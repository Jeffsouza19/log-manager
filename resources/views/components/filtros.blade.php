<form action="{{ route('drivers.index') }}" method="GET" id="filter-form" class="bg-white rounded-md mb-6 p-5 shadow-sm">
    <div class="mb-4">
        <span class="font-bold text-[22px] text-gray-800">Filtros</span>
    </div>

    <div class="flex flex-wrap gap-4">
        {{-- Data (Período) --}}
        <div class="flex flex-col gap-1 w-full max-w-[280px]">
            <label class="text-xs font-medium text-gray-400">
                Data <span class="text-gray-300">(Período)</span>
            </label>
            <div class="relative">
                <input
                    type="text"
                    id="date_range"
                    name="date_range"
                    value="{{ request('date_range') }}"
                    placeholder="Selecione o período..."
                    readonly
                    class="appearance-none w-full bg-white border border-gray-200 rounded-lg px-4 py-2 text-sm text-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer"
                >
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="flex flex-col gap-1 w-full max-w-[280px]">
            <label class="text-xs font-medium text-gray-400">Status</label>
            <div class="relative">
                <select name="status" onchange="this.form.submit()" class="appearance-none w-full bg-white border border-gray-200 rounded-lg px-4 py-2 text-sm text-gray-500 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                    <option value="" {{ !request('status') ? 'selected' : '' }} disabled>Selecionar status...</option>
                    <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Concluído</option>
                    <option value="warning" {{ request('status') == 'warning' ? 'selected' : '' }}>Próximo de terminar</option>
                    <option value="danger" {{ request('status') == 'danger' ? 'selected' : '' }}>Em Alerta</option>
                    <option value="">Todos</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>
    </div>
</form>

@once
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                flatpickr("#date_range", {
                    mode: "range",
                    dateFormat: "d/m/Y",
                    conjunction: " - ",
                    locale: "pt",
                    showMonths: 1,
                    onReady: function(selectedDates, dateStr, instance) {
                        const footer = document.createElement("div");
                        footer.className = "flatpickr-footer";
                        footer.innerHTML = `
                            <button type="button" class="btn-flatpickr-cancel">Cancelar</button>
                            <button type="button" class="btn-flatpickr-apply">Aplicar</button>
                        `;

                        footer.querySelector(".btn-flatpickr-cancel").addEventListener("click", () => {
                            instance.clear();
                            document.getElementById('filter-form').submit();
                        });

                        footer.querySelector(".btn-flatpickr-apply").addEventListener("click", () => {
                            instance.close();
                            document.getElementById('filter-form').submit();
                        });

                        instance.calendarContainer.appendChild(footer);
                    },
                    onClose: function() {
                        document.getElementById('filter-form').submit();
                    }
                });
            });
        </script>
    @endpush
@endonce
