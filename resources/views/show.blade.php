@extends('layouts.app')
@section('title' ,$task->title)

@section('content')
<div class="mb-4" >
        <a href="{{ route('tasks.index') }}" class="font-medium text-gray-700 underline decoration-pink-500"> <- Go Back </a>
</div>
<p class="mb-4 text-slate-700"> {{ $task->description }} </p>
@if ($task->Long_description)
    <p class="mb-4 text-slate-700"> {{ $task->Long_description }} </p>
@endif
<p class="mb-4 text-sm text-slate-500">Created {{ $task->created_at->diffForHumans() }} . Updated {{ $task->updated_at->diffForHumans() }} </p>
<p class="mb-4">
    @if ($task->completed)
    <span class="font-medium text-green-500">Completed </span>
    @else
    <span class="font-medium text-red-500"> Not Completed </span>

    @endif
</p>

<div class="flex gap-3 items-center">
<div >
    <a href="{{ route('tasks.edit' , ['task'=>$task]) }}"
         class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 transition"> Edit  </a>
</div>
<div>
    <form action="{{ route('tasks.toggle-completed' , ['task' => $task]) }}" method="POST">
        @csrf
        @method('PUT')
        <button type="submit" class="px-4 py-2
        {{ $task->completed
            ? 'bg-yellow-500 hover:bg-yellow-600 focus:ring-yellow-400'
            : 'bg-green-600 hover:bg-green-700 focus:ring-green-400' }}
        text-white text-sm font-medium rounded-lg shadow focus:outline-none focus:ring-2 transition"> mark as {{$task->completed?'not completed' : 'completed'}}</button>
    </form>
</div>
<div>
    <form action="{{ route('tasks.destroy' , ['task' => $task]) }}" method="post">
        @csrf
        @method('DELETE')
        <button type="submit"
         class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg shadow hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400 transition">
         Delete</button>

    </form>
</div>
</div>
@endsection
