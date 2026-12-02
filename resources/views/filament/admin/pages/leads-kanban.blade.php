<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex items-center gap-3">
            <label for="kanban-user-filter" class="text-sm font-medium text-gray-700 dark:text-gray-300">Filter by user:</label>
            <select id="kanban-user-filter" wire:model.live="filterUser" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">All users</option>
                @foreach($this->getUsers() as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500">Seret kartu antar kolom, atau gunakan dropdown status di tiap kartu (mode sentuh/keyboard).</p>
        </div>

        <div
            x-data="leadsKanban()"
            class="overflow-x-auto pb-4"
        >
            @php $columns = $this->getColumns(); @endphp
            <div class="flex gap-4 min-w-max">
                @foreach($columns as $col)
                    <div class="kanban-col w-72 flex-shrink-0 rounded-lg bg-gray-50 dark:bg-gray-900/40 p-3 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full" style="background:{{ $col['color'] }}"></span>
                                <span class="font-semibold text-sm">{{ $col['name'] }}</span>
                                <span class="text-xs text-gray-500">{{ $col['count'] }}</span>
                            </div>
                            @if($col['total_value'] > 0)
                                <span class="text-xs text-gray-500">Rp {{ number_format($col['total_value'], 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div
                            class="kanban-list min-h-12 space-y-2 rounded-md transition"
                            :class="dropTarget === {{ $col['id'] }} ? 'ring-2 ring-emerald-500 bg-emerald-50/50 dark:bg-emerald-950/20' : ''"
                            data-status-id="{{ $col['id'] }}"
                            x-on:dragover.prevent="dropTarget = {{ $col['id'] }}"
                            x-on:dragleave="dropTarget = null"
                            x-on:drop.prevent="onDrop({{ $col['id'] }})"
                        >
                            @foreach($col['leads'] as $lead)
                                <div
                                    class="kanban-card block rounded-md bg-white dark:bg-gray-800 p-3 shadow-sm border border-gray-200 dark:border-gray-700 hover:border-emerald-500 cursor-grab active:cursor-grabbing"
                                    draggable="true"
                                    x-on:dragstart="onDragStart($event, {{ $lead->id }}, {{ $col['id'] }})"
                                    x-on:dragend="onDragEnd()"
                                    data-lead-id="{{ $lead->id }}"
                                >
                                    <a href="/admin/leads/{{ $lead->id }}/edit" class="block rounded focus-visible:outline-2 focus-visible:outline-emerald-600">
                                        <div class="font-medium text-sm text-gray-900 dark:text-gray-100">{{ $lead->name }}</div>
                                        @if($lead->company)
                                            <div class="text-xs text-gray-500 mt-1">{{ $lead->company }}</div>
                                        @endif
                                        @if($lead->estimated_value)
                                            <div class="text-xs font-medium text-green-600 dark:text-green-400 mt-1">
                                                Rp {{ number_format($lead->estimated_value, 0, ',', '.') }}
                                            </div>
                                        @endif
                                        <div class="flex items-center justify-between mt-2 text-xs">
                                            @if($lead->source)
                                                <span class="px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">{{ $lead->source->name }}</span>
                                            @else
                                                <span></span>
                                            @endif
                                            @if($lead->assignedTo)
                                                <span class="text-gray-500">{{ $lead->assignedTo->name }}</span>
                                            @endif
                                        </div>
                                    </a>
                                    <label class="mt-2 flex items-center gap-1.5 text-[11px] text-gray-500">
                                        <span class="sr-only">Pindah status {{ $lead->name }}</span>
                                        <select
                                            class="w-full rounded border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-[11px] py-1 focus:ring-emerald-500 focus:border-emerald-500"
                                            @change="$wire.call('moveLead', {{ $lead->id }}, parseInt($event.target.value))"
                                            aria-label="Pindah {{ $lead->name }} ke status lain"
                                        >
                                            @foreach($columns as $opt)
                                                <option value="{{ $opt['id'] }}" @selected($opt['id'] === $col['id'])>{{ $opt['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @script
    <script>
        // Kanban drag-and-drop native (tanpa library eksternal).
        // Bekerja dengan mouse + keyboard/touch via dropdown status per kartu.
        window.leadsKanban = () => ({
            dragLeadId: null,
            dragSourceStatus: null,
            dropTarget: null,
            onDragStart(event, leadId, sourceStatusId) {
                this.dragLeadId = leadId;
                this.dragSourceStatus = sourceStatusId;
                try { event.dataTransfer.effectAllowed = 'move'; event.dataTransfer.setData('text/plain', String(leadId)); } catch (e) {}
            },
            onDragEnd() {
                this.dragLeadId = null;
                this.dragSourceStatus = null;
                this.dropTarget = null;
            },
            onDrop(targetStatusId) {
                const leadId = this.dragLeadId;
                const source = this.dragSourceStatus;
                this.dropTarget = null;
                if (leadId && source !== null && targetStatusId !== source) {
                    this.$wire.call('moveLead', leadId, targetStatusId);
                }
                this.dragLeadId = null;
                this.dragSourceStatus = null;
            },
        });
    </script>
    @endscript
</x-filament-panels::page>
