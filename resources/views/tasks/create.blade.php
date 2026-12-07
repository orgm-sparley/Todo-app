@extends('layouts.app')

@section('content')
    <h1>Create Task</h1>
    <a href="/tasks" class="btn btn-secondary mb-3">< Back to Task List</a>

     @if($errors->any())
      <div class="alert alert-danger" role="alert">  
      <ul>  
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
      </ul>  
      </div>
    @endif

    <form method="POST" action="/tasks">
    @csrf

    <div class="mb-3">
        <label for="description" class="form-label">Task Description</label>
        <input
            id="description"
            type="text"
            name="description"
            value="{{ old('description') }}"
            placeholder="Enter a task"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label for="due_date" class="form-label">Due Date</label>
        <input
            id="due_date"
            type="date"
            name="due_date"
            value="{{ old('due_date') }}"
            class="form-control"
        >
    </div>
    
    <div class="mb-3">
    <label for="priority" class="form-label">Priority</label>
    <select id="priority" name="priority" class="form-select">
        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
        <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
    </select>
</div>

    <button type="submit" class="btn btn-primary">Create Task</button>
</form>

@endsection



