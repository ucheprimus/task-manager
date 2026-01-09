@extends('layouts.app')

@section('title', 'My Projects')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h4 class="mb-0">
                    <i class="fas fa-folder me-2"></i>My Projects
                </h4>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>New Project
                </a>
            </div>

            <div class="card-body">
                @if($projects->isEmpty())
                    <div class="text-center py-5">
                        <div class="text-muted mb-4">
                            <i class="fas fa-folder-open fa-4x"></i>
                        </div>
                        <h5 class="text-muted mb-3">No projects yet</h5>
                        <p class="text-muted mb-4">Create a project to organize your tasks better</p>
                        <a href="{{ route('projects.create') }}" class="btn btn-primary px-4">
                            <i class="fas fa-plus me-2"></i>Create First Project
                        </a>
                    </div>
                @else
                    <div class="row">
                        @foreach($projects as $project)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-folder text-warning me-2"></i>
                                                {{ $project->name }}
                                            </h5>
                                            <span class="badge bg-primary rounded-pill">
                                                {{ $project->tasks->count() }} tasks
                                            </span>
                                        </div>
                                        
                                        <p class="text-muted small mb-3">
                                            Created {{ $project->created_at->diffForHumans() }}
                                        </p>
                                        
                                        <div class="btn-group w-100">
                                            <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}" 
                                               class="btn btn-sm btn-outline-primary flex-fill">
                                                <i class="fas fa-eye me-1"></i>View Tasks
                                            </a>
                                            <a href="{{ route('projects.edit', $project) }}" 
                                               class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('projects.destroy', $project) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this project and all its tasks?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection