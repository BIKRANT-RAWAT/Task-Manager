
@extends('layouts.app')

@section('title', $task->title)

@section('content')

  <div class="mb-5">
    <a href="{{ route('tasks.mainpg') }}"
      class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 transition hover:text-indigo-800">
      <span>←</span> Back to tasks
    </a>
  </div>

  <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    {{-- Task Header --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

      <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
        Task Details
      </span>

      @if ($task->completed)
        <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 ring-1 ring-green-200">
          <span class="h-2 w-2 rounded-full bg-green-500"></span>
          Completed
        </span>
      @else
        <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200">
          <span class="h-2 w-2 rounded-full bg-amber-500"></span>
          Pending
        </span>
      @endif

    </div>

    {{-- Task Description --}}
    <div class="mb-8">
      <h2 class="mb-3 text-xl font-bold leading-relaxed text-slate-900">
        {{ $task->title }}
      </h2>

      <p class="text-sm leading-7 text-slate-600">
        {{ $task->description }}
      </p>

      @if ($task->long_description)
        <div class="mt-5 rounded-xl bg-slate-50 p-5">
          <h3 class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
            Additional Details
          </h3>

          <p class="whitespace-pre-line text-sm leading-7 text-slate-600">
            {{ $task->long_description }}
          </p>
        </div>
      @endif
    </div>

    {{-- Timestamps --}}
    <div class="mb-8 grid grid-cols-1 gap-4 border-y border-slate-100 py-5 sm:grid-cols-2">

      <div>
        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
          Created
        </p>
        <p class="text-sm font-medium text-slate-700">
          {{ $task->created_at->diffForHumans() }}
        </p>
      </div>

      <div>
        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
          Last Updated
        </p>
        <p class="text-sm font-medium text-slate-700">
          {{ $task->updated_at->diffForHumans() }}
        </p>
      </div>

    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-wrap items-center gap-3">

      <a href="{{ route('tasks.edit', ['task' => $task]) }}"
        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        Edit Task
      </a>

      <form method="POST" action="{{ route('tasks.toggle-complete', ['task' => $task]) }}">
        @csrf
        @method('PUT')

        <button type="submit"
          class="inline-flex items-center justify-center rounded-lg border border-green-200 bg-green-50 px-5 py-2.5 text-sm font-semibold text-green-700 transition hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
          Mark as {{ $task->completed ? 'not completed' : 'completed' }}
        </button>
      </form>

      <form action="{{ route('tasks.destroy', ['task' => $task]) }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit"
          class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
          Delete Task
        </button>
      </form>

    </div>

  </div>

@endsection
