<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex flex-wrap items-center gap-3">
            <label for="task-kanban-project-filter" class="text-sm font-medium text-gray-700 dark:text-gray-300">Project:</label>
            <select id="task-kanban-project-filter" wire:model.live="filterProject" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">All projects</option>
                @foreach($this->getProjects() as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
            <label for="task-kanban-assignee-filter" class="text-sm font-medium text-gray-700 dark:text-gray-300">Assignee:</label>
            <select id="task-kanban-assignee-filter" wire:model.live="filterAssignee" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">All assignees</option>
                @foreach($this->getAssignees() as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500">Seret kartu antar kolom, atau gunakan dropdown status di tiap kartu (mode sentuh/keyboard). Done/Cancelled &gt; 90 hari disembunyikan.</p>
        </div>

        <div
            x-data="tasksKanban()"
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
                        </div>
                        <div
                            class="kanban-list min-h-12 space-y-2 rounded-md transition"
                            :class="dropTarget === '{{ $col['id'] }}' ? 'ring-2 ring-emerald-500 bg-emerald-50/50 dark:bg-emerald-950/20' : ''"
                            data-status-id="{{ $col['id'] }}"
                            x-on:dragover.prevent="dropTarget = '{{ $col['id'] }}'"
                            x-on:dragleave="dropTarget = null"
                            x-on:drop.prevent="onDrop('{{ $col['id'] }}')"
                        >
                            @foreach($col['tasks'] as $task)
                                <div
                                    class="kanban-card block rounded-md bg-white dark:bg-gray-800 p-3 shadow-sm border border-gray-200 dark:border-gray-700 hover:border-emerald-500 cursor-grab active:cursor-grabbing"
                                    draggable="true"
                                    x-on:dragstart="onDragStart($event, {{ $task->id }}, '{{ $col['id'] }}')"
                                    x-on:dragend="onDragEnd()"
                                    data-task-id="{{ $task->id }}"
                                >
                                    <a href="/admin/tasks/{{ $task->id }}/edit" class="block rounded focus-visible:outline-2 focus-visible:outline-emerald-600">
                                        <div class="font-medium text-sm text-gray-900 dark:text-gray-100">{{ $task->title }}</div>
                                        @if($task->project)
                                            <div class="text-xs text-gray-500 mt-1">{{ $task->project->name }}</div>
                                        @endif
                                        <div class="flex items-center justify-between mt-2 text-xs">
                                            <span class="px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 capitalize">{{ str_replace('_', ' ', $task->priority ?? 'medium') }}</span>
                                            @if($task->due_date)
                                                <span class="text-gray-500">{{ $task->due_date->format('d M Y') }}</span>
                                            @else
                                                <span></span>
                                            @endif
                                        </div>
                                        @if($task->assignees->isNotEmpty())
                                            <div class="text-xs text-gray-500 mt-1">{{ $task->assignees->pluck('name')->join(', ') }}</div>
                                        @endif
                                    </a>
                                    <label class="mt-2 flex items-center gap-1.5 text-[11px] text-gray-500">
                                        <span class="sr-only">Pindah status {{ $task->title }}</span>
                                        <select
                                            class="w-full rounded border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-[11px] py-1 focus:ring-emerald-500 focus:border-emerald-500"
                                            @change="$wire.call('moveTask', {{ $task->id }}, $event.target.value)"
                                            aria-label="Pindah {{ $task->title }} ke status lain"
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
        window.tasksKanban = () => ({
            dragTaskId: null,
            dragSourceStatus: null,
            dropTarget: null,
            onDragStart(event, taskId, sourceStatusId) {
                this.dragTaskId = taskId;
                this.dragSourceStatus = sourceStatusId;
                try { event.dataTransfer.effectAllowed = 'move'; event.dataTransfer.setData('text/plain', String(taskId)); } catch (e) {}
            },
            onDragEnd() {
                this.dragTaskId = null;
                this.dragSourceStatus = null;
                this.dropTarget = null;
            },
            onDrop(targetStatusId) {
                const taskId = this.dragTaskId;
                const source = this.dragSourceStatus;
                this.dropTarget = null;
                if (taskId && source !== null && targetStatusId !== source) {
                    this.$wire.call('moveTask', taskId, targetStatusId);
                }
                this.dragTaskId = null;
                this.dragSourceStatus = null;
            },
        });
    </script>
    @endscript
</x-filament-panels::page>
