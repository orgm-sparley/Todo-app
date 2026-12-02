@extends('layouts.app')

@section('content')
    <h1>Task List</h1>

   

    @foreach($tasks as $task)
    
        <div class="card  border-success " style="margin-bottom: 10px;">
            <div class="card-body">
                @if($task->completed_at)
                    <span class="badge bg-success">Completed</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif
                <p class="card-text"><a href="/tasks/{{ $task->id }}">{{ $task->description }}</a></p>

               <form action="/tasks/{{ $task->id }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete</button>
    </form>

            </div>
           
            
        </div>
    @endforeach

    <a href="/tasks/create" class="btn btn-primary btn-lg">New Task</a>

@endsection
