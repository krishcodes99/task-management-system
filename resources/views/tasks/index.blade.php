@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="d-flex justify-content-between mb-3">
    <h3>All Tasks</h3>
    <!--<a href="/tasks/create" class="btn btn-success">+ Add Task</a>  -->
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">
        + Add Task
    </button>
</div>

@if($tasks->count() > 0)

    @foreach($tasks as $task)
        <div class="card mb-3">
            <div class="card-body">

                <h5 class="{{ $task->is_completed ? 'completed-task' : '' }}">
                    {{ $task->title }}
                </h5>

                <p>{{ $task->description }}</p>

                <span class="badge {{ $task->is_completed ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ $task->is_completed ? 'Completed' : 'Pending' }}
                </span>

                <hr>

                <!-- Actions -->
                <form action="/tasks/{{ $task->id }}/toggle" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-primary btn-sm">
                        {{ $task->is_completed ? 'Undo' : 'Complete' }}
                    </button>
                </form>

                <form action="/tasks/{{ $task->id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirmDelete()">
                        Delete
                    </button>
                </form>

                <a href="/tasks/{{ $task->id }}" class="btn btn-info btn-sm text-white">View</a>
                <a href="/tasks/{{ $task->id }}/edit" class="btn btn-secondary btn-sm">Edit</a>

            </div>
        </div>
    @endforeach

@else
    <div class="alert alert-info">No tasks found.</div>
@endif

@endsection

<!-- Create Task Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form action="/tasks" method="POST">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title">Create Task</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control">
          </div>

          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>

      </form>

    </div>
  </div>
</div>