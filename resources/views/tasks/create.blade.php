@extends('layouts.app')

@section('content')
    <h1>Create Task</h1>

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

        
        <div class="form-group">
            @csrf
            <label for="description">Task Description</label>
            <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="Enter a task">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary mt-3">Create Task</button>
        </div>    
    </form>

@endsection



