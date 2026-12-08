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
        $tasks = Task::where('user_id', auth()->id())
        ->orderByRaw('completed_at IS NOT NULL ASC')
        ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
        ->orderBy('due_date', 'asc')
        ->orderBy('id', 'desc')
        ->get();
        
        //Display the tasks in the view

        // Return the view with the tasks data
        return view('tasks.index', [
            'tasks' => $tasks,
        ])
        ;
    }

////////////////// CREATE AND SAVE ///////////////////////////////////////////////////

   public function create()
    {

    return view('tasks.create');

    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'description' => 'required|string|max:255',
        'due_date' => 'nullable|date',
        'priority' => 'nullable|string|in:low,medium,high',
    ]);

    Task::create([
        'user_id' => auth()->id(),
        'description' => $validated['description'],
        'due_date' => $validated['due_date'],
        'priority' => $validated['priority'],
    ]);

    return redirect('/')->with('success', 'Task created successfully.');
    }

////////////////////////// READ ID //////////////////////////////////////////

    public function detail($id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        return view('tasks.detail', compact('task'));
    }


////////////////////// UPDATE /////////////////////////////////////////////

    public function edit($id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|string|in:low,medium,high',
        ]);

        $task->update([
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'priority' => $validated['priority'],
        ]);

        return redirect()->route('tasks.detail', ['id' => $task->id])->with('success', 'Task updated successfully.');
    }
  

/////////////////////////// DELETE //////////////////////////////////////////

    public function delete($id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        $task->delete();

        return redirect('/')->with('success', 'Task deleted successfully.');
    }


    ////////////////////////// COMPLETE TASK ////////////////////////////////////////

    public function complete($id)
    {
        $task = Task::where('user_id', auth()->id())->findOrfail($id);
        $task->completed_at = now();
        $task->save();

        return redirect('/tasks')->with('success', 'Task marked as completed.');
    }

  
    ////////////////////////// DUE DATE ////////////////////////////////////////

    public function setDueDate(Request $request, $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrfail($id);

        $validated = $request->validate([
            'due_date' => 'nullable|date',
        ]);

        $task->due_date = $validated['due_date'];
        $task->save();

        return redirect()->route('tasks.detail', ['id' => $task->id])->with('success', 'Due date updated successfully.');
    }



//////////////////////////// COMPLETED TASKS ////////////////////////////////////////

    public function completed()
    {
        $completedTasks = Task::where('user_id', auth()->id())
        ->whereNotNull('completed_at')->get();
        return view('tasks.completed', compact('completedTasks'));
    }


}       