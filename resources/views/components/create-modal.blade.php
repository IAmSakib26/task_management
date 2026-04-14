<div id="createModal" class="fixed inset-0 hidden bg-black/60 flex items-center justify-center">

    <div class="bg-[#020617] p-6 rounded-xl w-96 text-white">
        <h2 class="text-xl mb-4">Create Project</h2>

        <form id="createForm" method="post" action="{{ route('projects.store') }}">
            @csrf

            <select name="lead_id" class="w-full mb-3 p-2 bg-black rounded">
                <option>Select Project Manager</option>
                @foreach($project_managers as $project_manager)
                    <option value="{{ $project_manager->id }}">{{ $project_manager->full_name }}</option>
                @endforeach
            </select>

            <input type="text" name="project_title"
                placeholder="Title"
                class="w-full mb-3 p-2 bg-black rounded">

            <textarea name="project_description"
                placeholder="Description"
                class="w-full mb-3 p-2 bg-black rounded"></textarea>

            <button class="bg-cyan-500 px-3 py-1 rounded" type="submit">Save</button>
        </form>
    </div>

</div>
