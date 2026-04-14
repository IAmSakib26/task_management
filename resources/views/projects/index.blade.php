@extends('layouts.layout')
@include('components.create-modal')
@include('components.edit-modal')
@include('components.members-modal')
@section('content')

<div class="p-6">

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
        <h2 class="text-2xl font-bold text-white">Projects</h2>

        <button onclick="openCreateModal()"
            class="bg-cyan-500 px-4 py-2 rounded-lg text-white">
            + New Project
        </button>
    </div>

    <div class="bg-[#020617] rounded-xl p-4">
        <table class="w-full text-left text-gray-300">
            <thead>
                <tr class="border-b border-gray-700">
                    <th>ID</th>
                    <th>Title</th>
                    <th>Lead</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="projectTable">
                @foreach($projects as $project)
                    <tr class="border-b border-gray-800">
                        <td>{{ $project->id }}</td>
                        <td>{{ $project->project_title }}</td>
                        <td>{{ $project->lead->full_name }}</td>
                        <td>
                            <button onclick="openEditModal('{{ $project->id }}', '{{ $project->project_title }}', '{{ $project->project_description }}', '{{ $project->lead_id }}')"
                                class="text-blue-400">Edit</button>
                            <button onclick="openMemberModal('{{ $project->id }}')"
                                class="text-green-400">Add Members</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>


<script>
    $("#employees").select2({
        width: '100%',
        dropdownParent: $('#memberModal')
    });
    function openCreateModal() {

        $('#createModal').removeClass('hidden');
    }
    function openMemberModal(project_id,employees = []) {
        $('#project_id').val(project_id);

        $('#memberModal').removeClass('hidden');
    }
    function openEditModal(id,title,desc,lead) {

        $('#edit_id').val(id);
        $('#edit_title').val(title);
        $('#edit_description').val(desc);
        $('#edit_lead').val(lead);

        $('#editModal').removeClass('hidden');
    }
    // function openEditModal(id, title, desc, lead) {

    //     // $('#edit_id').val(id);
    //     // $('#edit_title').val(title);
    //     // $('#edit_description').val(desc);
    //     // $('#edit_lead').val(lead);

    //     $('#editModal').removeClass('hidden');
    // }
    function deleteProject(id) {
        if (!confirm('Delete this project?')) return;

        $.ajax({
            url: '/projects/' + id,
            type: 'DELETE',
            data: {_token: '{{ csrf_token() }}'},
            success: loadProjects
        });
    }
</script>


@endsection
