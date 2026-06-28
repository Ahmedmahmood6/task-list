@extends('layouts.app')
@section('title' , isset($task) ? 'Edit Task' : 'Add Task')

@section('content')
<form action=" {{isset($task) ? route('tasks.update' , ['task'=>$task->id]) : route('tasks.store') }} " method="POST">
    @csrf
    @isset($task)
    @method('PUT')
    @endisset
    <div>
        <label for="title">Title</label>
        <input type="text" name="title" id="title"
        class=" @error('title') @enderror border-red-500"
        value="{{ $task->title ?? old('title') }}">
        @error('title')
            <p class="error"> {{ $message }} </p>
        @enderror
    </div>
    <div>
        <label for="description">description</label>
        <textarea name="description" id="description" rows="5">{{ $task->description ?? old('description') }}</textarea>
        @error('description')
            <p class="error"> {{ $message }} </p>
        @enderror
    </div>
    <div>
        <label for="Long_description">Long description</label>
        <textarea name="Long_description" id="Long_description" rows="10">{{ $task->Long_description ?? old('Long_description') }}</textarea>
        @error('Long_description')
            <p class="error"> {{ $message }} </p>
        @enderror
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn">
            @isset($task)
                Updata Task
            @else
                Add Task
            @endisset
        </button>
        <a href="{{ route('tasks.index') }}" class="link">Cancel</a>
    </div>
</form>


@endsection
