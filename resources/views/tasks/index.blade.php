@extends('layouts.app')

@section('content')
    <h1>Task List</h1>

   

    @foreach($tasks as $task)
    
        <div class="card mb-3 {{ $task->completed_at ? 'border-success' : 'border-warning' }}">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($task->completed_at)
    <span class="badge bg-success">Completed</span>
@else
    @if($task->due_date && $task->due_date->isBefore(today()))
        <span class="badge bg-danger text-white">Overdue</span>
    @else
        <span class="badge bg-warning text-dark">Pending</span>
    @endif

    <span class="badge bg-light text-dark border">
        Due: {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'No due date' }}
    </span>

    @php
        $priority = $task->priority ?? 'medium';
        $priorityBadge = match ($priority) {
            'high' => 'bg-danger text-white',
            'medium' => 'bg-warning text-dark',
            default => 'bg-info text-dark',
        };
    @endphp

    <span class="badge {{ $priorityBadge }}">
        Priority: {{ ucfirst($priority) }}
    </span>
@endif

               
            </div>

            <form action="/tasks/{{ $task->id }}" method="POST" class="m-0">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>

        <p class="card-text fs-5 mb-0">
            <a href="/tasks/{{ $task->id }}" class="text-decoration-none">
                {{ $task->description }}
            </a>
        </p>
    </div>
</div>
    @endforeach

    <a href="/tasks/create" class="btn btn-primary btn-lg">New Task</a>

@endsection
