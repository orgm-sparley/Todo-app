@extends('layouts.app')

@section('content')
    <div class="mb-3">
        @if($task->completed_at)
        <a href="/tasks/completed" class="btn btn-link ps-0">&larr; Back to Completed Tasks</a>
        @else
        <a href="/tasks" class="btn btn-link ps-0">&larr; Back to Task List</a>
        @endif
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-2">
                @if($task->completed_at)
                    <span class="badge bg-success">Completed {{ $task->completed_at ? $task->completed_at->format('Y-m-d') : 'N/A' }}</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif

                
                @if(!$task->completed_at)
                  
                <span class="badge bg-light text-dark border">
                    Due: {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'No due date' }}
                </span>
                  <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info') }} text-dark border">
                    Priority: {{ ucfirst($task->priority) }}
                </span>
                @endif
            </div>

            <h1 class="h3 mb-3">{{ $task->description }}</h1>

            <div class="d-flex flex-wrap gap-2">
                <a href="/tasks/{{ $task->id }}/edit" class="btn btn-primary">Edit</a>

                <form method="POST" action="{{ route('tasks.complete', $task->id) }}" class="m-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        {{ $task->completed_at ? 'Completed' : 'Mark Completed' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="h6 mb-3">Update Due Date</h2>

            <form method="POST" action="{{ route('tasks.setDueDate', $task->id) }}" class="row g-2 align-items-center">
                @csrf
                @method('PATCH')

                <div class="col-auto">
                    <label for="due_date" class="visually-hidden">Due Date</label>
                    <input
                        id="due_date"
                        type="date"
                        name="due_date"
                        value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                        class="form-control"
                    >
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">Save Due Date</button>
                </div>
            </form>
        </div>
    </div>
@endsection