@extends('layouts.app')

@section('content')
    <h1>Task List</h1>

   

    @foreach($tasks as $task)
        <div class="card @if($task->isCompleted()) border-success @endif" style="margin-bottom: 10px;">
            <div class="card-body">
                <p class="card-text">{{ $task->description }}</p>

                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf
                    @method('PATCH')
                    @if(!$task->isCompleted())
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-light">Complete</button>
                        </div>
                    
                </form>
                @else
                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                    @endif
                </form>

            </div>
           
            
        </div>
    @endforeach

    <a href="/tasks/create" class="btn btn-primary btn-lg">New Task</a>

@endsection
