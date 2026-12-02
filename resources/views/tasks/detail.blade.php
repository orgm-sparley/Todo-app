@extends('layouts.app')

@section('content')
    <h1>Task Details</h1>
    <p>{{ $task->description }}</p>

    <a href="/tasks/{{ $task->id }}/edit" class="btn btn-primary">Edit</a>

    <form method="POST" action="{{ route('tasks.complete', $task->id) }}" class="d-inline">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-success">
        {{ is_null($task->completed_at) ? 'Mark Completed' : 'Completed' }}
    </button>
</form>
@endsection