@extends('layouts.app')

@section('content')
    <h1>Edit Task</h1>
    <form method="POST" action="/tasks/{{ $task->id }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="description">Task Description</label>
            <input id="description" type="text" name="description" value="{{ $task->description }}" placeholder="Enter a task">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary mt-3">Update Task</button>
        </div>
    </form>
    
    
@endsection
