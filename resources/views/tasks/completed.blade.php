@extends('layouts.app')

@section('content')
    <h1>Completed Tasks</h1>

    @forelse($completedTasks as $task)
        <div class="card border-success mb-3">
            <div class="card-body">
                <p class="card-text">
                    <a href="/tasks/{{ $task->id }}">{{ $task->description }}</a>
                </p>
                    <span class="badge bg-success">Completed {{ $task->completed_at ? $task->completed_at->format('Y-m-d') : 'N/A' }}</span>

                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <p>No completed tasks yet.</p>
    @endforelse

    <a href="/tasks/create" class="btn btn-primary btn-lg">New Task</a>
    <a href="/tasks" class="btn btn-secondary btn-lg">Back to All Tasks</a>
@endsection

