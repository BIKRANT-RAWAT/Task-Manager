
@extends('layouts.app')

@section('title', isset($task) ? 'Edit Task' : 'Add Task')

@section('content')

  <div class="mb-5">
    <a href="{{ route('tasks.mainpg') }}"
      class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 transition hover:text-indigo-800">
      <span>←</span> Back to tasks
    </a>
  </div>

  <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="mb-7">
      <h2 class="text-lg font-bold text-slate-900">
        @isset($task)
          Update your task details
        @else
          Create a new task
        @endisset
      </h2>

      <p class="mt-1 text-sm text-slate-500">
        Fill in the information below to
        @isset($task)
          update your task.
        @else
          add a task to your list.
        @endisset
      </p>
    </div>

    <form method="POST"
      action="{{ isset($task) ? route('tasks.update', ['task' => $task->id]) : route('tasks.store') }}">

      @csrf

      @isset($task)
        @method('PUT')
      @endisset

      {{-- Title --}}
      <div class="mb-6">
        <label for="title">
          Task Title <span class="text-red-500">*</span>
        </label>

        <input type="text" name="title" id="title"
          placeholder="e.g. Complete Laravel project"
          @class([
            'border-red-500 focus:border-red-500 focus:ring-red-100' => $errors->has('title')
          ])
          value="{{ $task->title ?? old('title') }}" />

        @error('title')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>

      {{-- Description --}}
      <div class="mb-6">
        <label for="description">
          Short Description <span class="text-red-500">*</span>
        </label>

        <textarea name="description" id="description"
          placeholder="Write a brief summary of your task..."
          @class([
            'border-red-500 focus:border-red-500 focus:ring-red-100' => $errors->has('description')
          ])
          rows="4">{{ $task->description ?? old('description') }}</textarea>

        @error('description')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>

      {{-- Long Description --}}
      <div class="mb-7">
        <label for="long_description">
          Additional Details
          <span class="font-normal normal-case text-slate-400">(Optional)</span>
        </label>

        <textarea name="long_description" id="long_description"
          placeholder="Add any additional information or notes..."
          @class([
            'border-red-500 focus:border-red-500 focus:ring-red-100' => $errors->has('long_description')
          ])
          rows="7">{{ $task->long_description ?? old('long_description') }}</textarea>

        @error('long_description')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>

      {{-- Buttons --}}
      <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-6">

        <button type="submit"
          class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">

          @isset($task)
            Update Task
          @else
            Create Task
          @endisset

        </button>

        <a href="{{ route('tasks.mainpg') }}"
          class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-6 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
          Cancel
        </a>

      </div>

    </form>

  </div>

@endsection
