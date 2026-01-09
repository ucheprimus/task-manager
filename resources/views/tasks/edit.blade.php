@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center">
                    <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2 text-primary"></i>Edit Task
                    </h5>
                </div>
            </div>

            <div class="card-body p-4">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label fw-medium">
                            <i class="fas fa-heading me-2 text-muted"></i>Task Name *
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $task->name) }}" 
                               placeholder="Enter task name"
                               required
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="project_id" class="form-label fw-medium">
                            <i class="fas fa-folder me-2 text-muted"></i>Project (Optional)
                        </label>
                        <select class="form-select @error('project_id') is-invalid @enderror" 
                                id="project_id" 
                                name="project_id">
                            <option value="">No Project (General Tasks)</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ old('project_id', $task->project_id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <small class="text-muted d-block mb-1">
                                        <i class="fas fa-info-circle me-1"></i>Task Details
                                    </small>
                                    <div class="d-flex justify-content-between">
                                        <span>Priority:</span>
                                        <span class="badge bg-primary">#{{ $task->priority }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <span>Created:</span>
                                        <span>{{ $task->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <span>Updated:</span>
                                        <span>{{ $task->updated_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('tasks.index') }}" class="btn btn-lg btn-outline-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-lg btn-primary">
                            <i class="fas fa-save me-2"></i>Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection