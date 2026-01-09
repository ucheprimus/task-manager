<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        return view('projects.index', [
            'projects' => Project::where('user_id', Auth::id())->get()
        ]);
    }

    public function create(): View
    {
        return view('projects.create');
    }


    public function edit(Project $project): View
    {
        $this->authorize('update', $project);
        
        return view('projects.edit', compact('project'));
    }

public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|min:3|unique:projects,name,NULL,id,user_id,' . Auth::id()
    ], [
        'name.required' => 'Project name is required',
        'name.min' => 'Project name must be at least 3 characters',
        'name.unique' => 'You already have a project with this name'
    ]);

    Project::create(array_merge($validated, ['user_id' => Auth::id()]));

    return redirect()->route('projects.index')
        ->with('success', 'Project "' . $validated['name'] . '" created successfully!');
}

public function update(Request $request, Project $project): RedirectResponse
{
    $this->authorize('update', $project);
    
    $validated = $request->validate([
        'name' => 'required|string|max:255|min:3|unique:projects,name,' . $project->id . ',id,user_id,' . Auth::id()
    ], [
        'name.required' => 'Project name is required',
        'name.min' => 'Project name must be at least 3 characters',
        'name.unique' => 'You already have a project with this name'
    ]);

    $project->update($validated);

    return redirect()->route('projects.index')
        ->with('success', 'Project "' . $validated['name'] . '" updated successfully!');
}

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);
        
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}