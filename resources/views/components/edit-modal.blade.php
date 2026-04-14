<div id="editModal" class="fixed inset-0 hidden bg-black/60 flex items-center justify-center">

    <div class="bg-[#020617] p-6 rounded-xl w-96 text-white">
        <h2 class="text-xl mb-4">Edit Project</h2>

        <form id="editForm">
            <input type="hidden" id="edit_id">

            <select id="edit_lead" class="w-full mb-3 p-2 bg-black rounded">
                @foreach($project_managers as $project_manager)
                    <option value="{{ $project_manager->id }}">{{ $project_manager->full_name }}</option>
                @endforeach
            </select>

            <input type="text" id="edit_title"
                class="w-full mb-3 p-2 bg-black rounded">

            <textarea id="edit_description"
                class="w-full mb-3 p-2 bg-black rounded"></textarea>

            <button class="bg-indigo-500 px-3 py-1 rounded">Update</button>
        </form>
    </div>

</div>
