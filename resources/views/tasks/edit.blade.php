@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <a href="{{ route('tasks.index') }}" class="back-link">← Back to Tasks</a>

    <h2 style="color: #333; margin-bottom: 25px; font-size: 1.8em;">Edit Task</h2>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Task Title *</label>
            <input 
                type="text" 
                name="title" 
                id="title" 
                class="form-control" 
                placeholder="Enter task title"
                value="{{ old('title', $task->title) }}"
                required
            >
            @error('title')
                <span style="color: #dc3545; font-size: 14px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea 
                name="description" 
                id="description" 
                class="form-control" 
                placeholder="Enter task description (optional)"
            >{{ old('description', $task->description) }}</textarea>
            @error('description')
                <span style="color: #dc3545; font-size: 14px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">✓ Update Task</button>
            <a href="{{ route('tasks.index') }}" class="btn" style="background: #6c757d; color: white;">Cancel</a>
        </div>
    </form>
@endsection
