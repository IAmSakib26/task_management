@extends('layouts.layout')
@section('content')

<main class="p-6">

<!-- Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- Running Projects -->
    <div class="neon-card p-5 rounded-2xl neon-glow">
        <h3 class="text-gray-400">Running Projects</h3>
        <p class="text-3xl font-bold text-cyan-400 mt-2">
            {{ $runningProjects ?? 0 }}
        </p>
    </div>

    <!-- Completed Tasks -->
    <div class="neon-card p-5 rounded-2xl neon-glow">
        <h3 class="text-gray-400">Completed Tasks</h3>
        <p class="text-3xl font-bold text-green-400 mt-2">
            {{ $completedTasks ?? 0 }}
        </p>
    </div>

    <!-- In Progress -->
    <div class="neon-card p-5 rounded-2xl neon-glow">
        <h3 class="text-gray-400">In Progress</h3>
        <p class="text-3xl font-bold text-blue-400 mt-2">
            {{ $inProgressTasks ?? 0 }}
        </p>
    </div>

    <!-- Pending -->
    <div class="neon-card p-5 rounded-2xl neon-glow">
        <h3 class="text-gray-400">Pending Tasks</h3>
        <p class="text-3xl font-bold text-yellow-400 mt-2">
            {{ $pendingTasks ?? 0 }}
        </p>
    </div>

</div>

</main>

@endsection
