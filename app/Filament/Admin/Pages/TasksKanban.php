<?php

namespace App\Filament\Admin\Pages;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class TasksKanban extends Page
{
    protected string $view = 'filament.admin.pages.tasks-kanban';

    protected static string|\BackedEnum|null $navigationIcon = 'tabler-list';

    protected static ?string $navigationLabel = 'Tasks Kanban';

    protected static string|\UnitEnum|null $navigationGroup = 'Proyek';

    protected static ?int $navigationSort = 7;

    protected static ?string $title = 'Tasks Kanban';

    protected static ?string $slug = 'tasks-kanban';

    public ?int $filterProject = null;

    public ?int $filterAssignee = null;

    public const STATUSES = [
        'todo' => ['label' => 'To Do', 'color' => '#94a3b8'],
        'in_progress' => ['label' => 'In Progress', 'color' => '#3b82f6'],
        'in_review' => ['label' => 'In Review', 'color' => '#f59e0b'],
        'done' => ['label' => 'Done', 'color' => '#22c55e'],
        'cancelled' => ['label' => 'Cancelled', 'color' => '#ef4444'],
    ];

    public function getTitle(): string|Htmlable
    {
        return 'Tasks Kanban';
    }

    protected function baseQuery()
    {
        $cutoff = now()->subDays(90);

        $query = Task::query()
            ->select(['id', 'title', 'status', 'priority', 'due_date', 'project_id', 'completed_at', 'updated_at'])
            ->with([
                'project:id,name',
                'assignees:id,name',
            ]);

        if ($this->filterProject) {
            $query->where('project_id', $this->filterProject);
        }

        if ($this->filterAssignee) {
            $query->whereHas('assignees', fn ($q) => $q->where('users.id', $this->filterAssignee));
        }

        // Exclude done/cancelled older than 90 days (by completed_at, fallback to updated_at).
        $query->where(function ($q) use ($cutoff) {
            $q->whereNotIn('status', ['done', 'cancelled'])
                ->orWhere('completed_at', '>=', $cutoff)
                ->orWhere(fn ($q2) => $q2
                    ->whereIn('status', ['done', 'cancelled'])
                    ->whereNull('completed_at')
                    ->where('updated_at', '>=', $cutoff));
        });

        return $query;
    }

    public function getColumns(): array
    {
        $grouped = $this->baseQuery()->get()->groupBy('status');

        return collect(static::STATUSES)->map(function ($meta, $status) use ($grouped) {
            $tasks = $grouped->get($status, collect());

            return [
                'id' => $status,
                'name' => $meta['label'],
                'color' => $meta['color'],
                'tasks' => $tasks,
                'count' => $tasks->count(),
            ];
        })->values()->all();
    }

    public function getProjects(): array
    {
        return Project::orderBy('name')->pluck('name', 'id')->toArray();
    }

    public function getAssignees(): array
    {
        return User::where('is_active', true)->orderBy('name')->pluck('name', 'id')->toArray();
    }

    public function moveTask(int $taskId, string $status): void
    {
        if (! array_key_exists($status, static::STATUSES)) {
            return;
        }

        $task = Task::find($taskId);
        if (! $task) {
            return;
        }

        $task->update([
            'status' => $status,
            'completed_at' => in_array($status, ['done', 'cancelled'], true)
                ? ($task->completed_at ?? now())
                : null,
        ]);
    }
}
