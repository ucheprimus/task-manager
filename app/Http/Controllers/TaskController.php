<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

// In the index method, replace with:
public function index(Request $request): View
{
    $query = Task::where('user_id', Auth::id());
    
    // Filter by project if selected
    if ($request->has('project_id') && $request->project_id) {
        $query->where('project_id', $request->project_id);
    }
    
    // Add pagination - 10 tasks per page
    $tasks = $query->orderBy('priority')->paginate(10);
    
    return view('tasks.index', [
        'tasks' => $tasks,
        'projects' => Project::where('user_id', Auth::id())->get(),
        'selectedProject' => $request->project_id
    ]);
}


    public function create(): View
    {
        return view('tasks.create', [
            'projects' => Project::where('user_id', Auth::id())->get()
        ]);
    }



public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|min:3',
        'project_id' => 'nullable|exists:projects,id,user_id,' . Auth::id()
    ], [
        'name.required' => 'Task name is required',
        'name.min' => 'Task name must be at least 3 characters',
        'project_id.exists' => 'Selected project does not exist or you do not have permission'
    ]);

    Task::create(array_merge($validated, ['user_id' => Auth::id()]));

    return redirect()->route('tasks.index')
        ->with('success', 'Task "' . $validated['name'] . '" created successfully!');
}

// Update update method
public function update(Request $request, Task $task): RedirectResponse
{
    $this->authorize('update', $task);
    
    $validated = $request->validate([
        'name' => 'required|string|max:255|min:3',
        'project_id' => 'nullable|exists:projects,id,user_id,' . Auth::id()
    ], [
        'name.required' => 'Task name is required',
        'name.min' => 'Task name must be at least 3 characters',
        'project_id.exists' => 'Selected project does not exist or you do not have permission'
    ]);

    $task->update($validated);

    return redirect()->route('tasks.index')
        ->with('success', 'Task "' . $validated['name'] . '" updated successfully!');
}

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);
        
        return view('tasks.edit', [
            'task' => $task,
            'projects' => Project::where('user_id', Auth::id())->get()
        ]);
    }


    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }


    
// Update the reorder method to fix JSON response:
public function reorder(Request $request)
{
    $request->validate([
        'task_ids' => 'required|array',
        'task_ids.*' => 'exists:tasks,id,user_id,' . Auth::id()
    ]);

    $taskIds = $request->task_ids;
    
    \DB::transaction(function () use ($taskIds) {
        foreach ($taskIds as $index => $taskId) {
            Task::where('id', $taskId)
                ->where('user_id', Auth::id())
                ->update(['priority' => $index + 1]);
        }
    });

    // Return proper JSON response
    return response()->json([
        'success' => true,
        'message' => 'Tasks reordered successfully'
    ]);
}


    
}