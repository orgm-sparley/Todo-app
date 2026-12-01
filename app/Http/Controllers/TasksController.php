<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TasksController extends Controller
{
///////////////////////////////////////////////////////////////////////
    public function index()
    {
        // Retrieve all tasks from the database
        $tasks = Task::orderBy('completed_at')
        ->orderBy('id', 'desc')
        ->get();
        
        //Display the tasks in the view

        // Return the view with the tasks data
        return view('tasks.index', [
            'tasks' => $tasks,
        ])
        ;
    }

/////////////////////////////////////////////////////////////////////
    public function create()
    {
        return view('tasks.create');
    }

////////////////////////////////////////////////////////////////////
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
        ]);

        Task::create([
            'description' => $request->input('description'),
        ]);

        return redirect('/')->with('success', 'Task created successfully.');
    }

///////////////////////////////////////////////////////////////////
    public function update(Request $request, $id)
    {
        $task = Task::where('id', $id)->first();

        $task->completed_at = now();
        $task->save();

        return redirect('/');
    }

////////////////////////////////////////////////////////////////////
    public function delete($id)
    {
        $task = Task::where('id', $id)->first();
        $task->delete();

        return redirect('/');
    }

/////////////////////////////////////////////////////////////////////    
}
