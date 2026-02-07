@extends('layouts.app')

@section('title', 'All Tasks - Task Manager')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="color: #333; font-size: 1.8em;">My Tasks</h2>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">➕ Add New Task</a>
    </div>

    @if($tasks->count() > 0)
        @foreach($tasks as $task)
            <div class="task-item {{ $task->completed ? 'completed' : '' }}">
                <h3>{{ $task->title }}</h3>
                
                @if($task->description)
                    <p>{{ $task->description }}</p>
                @endif

                <div class="task-actions">
                    <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $task->completed ? 'btn-warning' : 'btn-success' }}">
                            {{ $task->completed ? '↩️ Mark Incomplete' : '✓ Mark Complete' }}
                        </button>
                    </form>

                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-primary">✏️ Edit</a>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">🗑️ Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    @else
        <div class="empty-state">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <h3>No tasks yet!</h3>
            <p>Create your first task to get started.</p>
            <br>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">➕ Create Your First Task</a>
        </div>
    @endif
@endsection
