@extends('layouts.app')

@section('content')
    <h1>Edit Task</h1>
    <form method="POST" action="/tasks/{{ $task->id }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="description">Task Description</label>
            <input id="description" type="text" name="description" value="{{ $task->description }}" placeholder="Enter a task">
            <label for="due_date">Due Date</label>
            <input id="due_date" type="date" name="due_date" value="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}">
            <label for="priority">Priority</label>
            <select id="priority" name="priority">
                <option value="low" {{ $task->priority === 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ $task->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ $task->priority === 'high' ? 'selected' : '' }}>High</option>
            </select>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary mt-3">Update Task</button>
        </div>
    </form>
    
    
@endsection
