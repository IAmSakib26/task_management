@extends('layouts.layout')
@include('components.task-create-modal')
@include('components.task-edit-modal')
@section('content')

<div class="p-6 text-white">

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-500/20 text-green-400 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="bg-red-500/20 text-red-400 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold">Tasks</h2>

        <button onclick="openCreateModal()"
            class="bg-cyan-500 px-4 py-2 rounded-lg">
            + New Task
        </button>
    </div>

    <div class="bg-[#020617] p-4 rounded-xl">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-gray-700">
                    <th>Title</th>
                    <th>Project</th>
                    <th>Employee</th>
                    <th>Status</th>
                    <th>Submission</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="taskTable">
                @foreach($tasks as $task)
                    <tr class="border-b border-gray-800">
                        <td>{{ $task->task_title }}</td>
                        <td>{{ $task->project->project_title }}</td>
                        <td>{{ $task->employee->full_name }}</td>
                        <td>{{ $task->status }}</td>
                        <td>{{ $task->submission_date }}</td>
                        @if($task->employee_id == Auth::user()->id)
                        <td>
                            <button onclick="openEditModal('{{ $task->id }}')" type="button" class="text-blue-400">Update</button>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400">🗑️</button>
                            </form>
                        </td>
                        @else
                        <td class="text-red-400">Unable to take actions</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
<script>
    function openCreateModal() {
        $('#createModal').removeClass('hidden');
    }
    function openEditModal(id) {
        $('#editModal').removeClass('hidden');
        $('#task_id').val(id);
    }
</script>
@endsection
