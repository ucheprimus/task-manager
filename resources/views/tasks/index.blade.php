@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h4 class="mb-0">
                    <i class="fas fa-tasks me-2"></i>My Tasks
                    @if(request('project_id'))
                        @php
                            $selectedProject = $projects->where('id', request('project_id'))->first();
                        @endphp
                        @if($selectedProject)
                            <small class="text-muted">({{ $selectedProject->name }})</small>
                        @endif
                    @endif
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-folder me-1"></i>Projects
                    </a>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Add Task
                    </a>
                </div>
            </div>

            <div class="card-body">
                <!-- Project Filter -->
                <div class="mb-4 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="project-filter" class="form-label fw-medium">Filter by Project</label>
                            <select id="project-filter" class="form-select">
                                <option value="">All Projects</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }} ({{ $project->tasks->count() }} tasks)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            @if(request('project_id'))
                                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Clear Filter
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                @if($tasks->isEmpty())
                    <div class="text-center py-5">
                        <div class="text-muted mb-4">
                            <i class="fas fa-clipboard-list fa-4x"></i>
                        </div>
                        <h5 class="text-muted mb-3">No tasks yet</h5>
                        <p class="text-muted mb-4">Get started by creating your first task!</p>
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary px-4">
                            <i class="fas fa-plus me-2"></i>Create Your First Task
                        </a>
                    </div>
                @else
                    <!-- Task Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted mb-1">Total Tasks</h6>
                                    <h3 class="mb-0">{{ $tasks->total() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted mb-1">Showing</h6>
                                    <h3 class="mb-0">{{ $tasks->count() }} of {{ $tasks->total() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted mb-1">Page</h6>
                                    <h3 class="mb-0">{{ $tasks->currentPage() }}/{{ $tasks->lastPage() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="task-list" class="list-group list-group-flush">
                        @foreach($tasks as $task)
                            <div class="list-group-item task-item d-flex justify-content-between align-items-center py-3 px-4"
                                 data-task-id="{{ $task->id }}" 
                                 data-project-id="{{ $task->project_id }}">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <div class="handle me-3 text-muted" style="cursor: move;" title="Drag to reorder">
                                        <i class="fas fa-grip-vertical fa-lg"></i>
                                    </div>
                                    <div class="priority-badge bg-primary text-white me-3">
                                        {{ ($tasks->currentPage() - 1) * $tasks->perPage() + $loop->iteration }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-medium">{{ $task->name }}</h6>
                                        <div class="d-flex align-items-center">
                                            @if($task->project)
                                                <span class="badge bg-info me-2">
                                                    <i class="fas fa-folder me-1"></i>{{ $task->project->name }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-folder me-1"></i>No Project
                                                </span>
                                            @endif
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $task->created_at->format('M d, Y') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn-group">
                                    <a href="{{ route('tasks.edit', $task) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($tasks->hasPages())
                        <div class="mt-4">
                            <nav aria-label="Task navigation">
                                <ul class="pagination justify-content-center">
                                    {{-- Previous Page Link --}}
                                    @if($tasks->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="fas fa-chevron-left"></i>
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $tasks->previousPageUrl() }}{{ request('project_id') ? '&project_id=' . request('project_id') : '' }}" aria-label="Previous">
                                                <i class="fas fa-chevron-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach(range(1, $tasks->lastPage()) as $page)
                                        @if($page == $tasks->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @elseif($page >= $tasks->currentPage() - 2 && $page <= $tasks->currentPage() + 2)
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $tasks->url($page) }}{{ request('project_id') ? '&project_id=' . request('project_id') : '' }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if($tasks->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $tasks->nextPageUrl() }}{{ request('project_id') ? '&project_id=' . request('project_id') : '' }}" aria-label="Next">
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="fas fa-chevron-right"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                            <div class="text-center text-muted mt-2">
                                <small>Showing {{ $tasks->firstItem() }} to {{ $tasks->lastItem() }} of {{ $tasks->total() }} tasks</small>
                            </div>
                        </div>
                    @endif

                    <div class="mt-4 text-center text-muted">
                        <small>
                            <i class="fas fa-lightbulb me-1"></i>
                            Drag and drop tasks to reorder them. Priority updates automatically.
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const taskList = document.getElementById('task-list');
    
    if (taskList) {
        // Initialize SortableJS
        const sortable = new Sortable(taskList, {
            handle: '.handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            filter: '.ignore-drag',
            preventOnFilter: false,
            
            onEnd: function(evt) {
                // Collect all task IDs in new order
                const taskItems = Array.from(taskList.querySelectorAll('.task-item'));
                const taskIds = taskItems.map(item => item.dataset.taskId);
                
                // Get CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                // Show loading state
                const loadingAlert = showAlert('Updating priorities...', 'info', false);
                
                // Send AJAX request to update priorities
                fetch('{{ route("tasks.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        task_ids: taskIds,
                        project_id: document.getElementById('project-filter')?.value || ''
                    })
                })
                .then(response => {
                    // First check if response is OK
                    if (!response.ok) {
                        // Try to get error message from response
                        return response.json().then(data => {
                            throw new Error(data.message || 'Network response was not ok');
                        }).catch(() => {
                            throw new Error('Network response was not ok');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Remove loading alert
                        if (loadingAlert) loadingAlert.remove();
                        
                        // Update priority numbers visually
                        taskItems.forEach((item, index) => {
                            const badge = item.querySelector('.priority-badge');
                            if (badge) {
                                badge.textContent = index + 1;
                            }
                        });
                        
                        // Show success message
                        showAlert('Tasks reordered successfully! Priority updated.', 'success');
                    } else {
                        // Remove loading alert
                        if (loadingAlert) loadingAlert.remove();
                        
                        showAlert(data.message || 'Failed to reorder tasks', 'danger');
                        // Revert to original order
                        sortable.sort(Array.from(taskList.children).map(child => child.dataset.originalPosition));
                    }
                })
                .catch(error => {
                    // Remove loading alert
                    if (loadingAlert) loadingAlert.remove();
                    
                    console.error('Error:', error);
                    
                    // Check if it's a CSRF token mismatch error
                    if (error.message.includes('CSRF token') || error.message.includes('419')) {
                        showAlert('Session expired. Please refresh the page and try again.', 'danger');
                    } else {
                        showAlert('Error reordering tasks: ' + error.message, 'danger');
                    }
                    
                    // Revert to original order
                    sortable.sort(Array.from(taskList.children).map(child => child.dataset.originalPosition));
                });
            }
        });
        
        // Store original positions
        document.querySelectorAll('.task-item').forEach((item, index) => {
            item.dataset.originalPosition = index;
        });
    }
    
    // Function to show alert
    function showAlert(message, type, autoRemove = true) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert-dynamic');
        existingAlerts.forEach(alert => {
            if (!alert.classList.contains('alert-info')) { // Keep loading alerts
                alert.remove();
            }
        });
        
        // Create new alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dynamic alert-dismissible fade show mt-3`;
        
        // Don't add dismiss button for loading alerts
        if (type === 'info') {
            alertDiv.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="spinner-border spinner-border-sm me-2" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <span>${message}</span>
                </div>
            `;
        } else {
            alertDiv.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
        }
        
        const cardBody = document.querySelector('.card-body');
        const taskList = document.getElementById('task-list');
        
        if (taskList) {
            cardBody.insertBefore(alertDiv, taskList.nextSibling);
        } else {
            cardBody.appendChild(alertDiv);
        }
        
        // Auto remove after 3 seconds (only for non-loading alerts)
        if (autoRemove && type !== 'info') {
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
        }
        
        return alertDiv; // Return alert element for later removal
    }
    
    // Project filter functionality
    const projectFilter = document.getElementById('project-filter');
    if (projectFilter) {
        projectFilter.addEventListener('change', function() {
            const projectId = this.value;
            if (projectId) {
                window.location.href = `{{ route('tasks.index') }}?project_id=${projectId}`;
            } else {
                window.location.href = `{{ route('tasks.index') }}`;
            }
        });
    }
});
</script>

<style>
.sortable-ghost {
    opacity: 0.4;
    background-color: #e9ecef;
}

.sortable-chosen {
    background-color: #f8f9fa;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.sortable-drag {
    opacity: 1 !important;
    transform: rotate(2deg);
}

.priority-badge {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-weight: bold;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.task-item {
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.task-item:hover {
    border-left-color: #0d6efd;
    background-color: #f8f9fa;
}

.handle:hover {
    color: #0d6efd !important;
}

.page-link {
    cursor: pointer;
}

.page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
</style>
@endsection