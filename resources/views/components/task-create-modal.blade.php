<div id="createModal" class="fixed inset-0 hidden bg-black/60 flex items-center justify-center">

    <div class="bg-[#020617] p-6 rounded-xl w-96">
        <h2 class="text-xl mb-4">Create Task</h2>

        <form id="createForm" action="{{ route('tasks.store') }}" method="post">
            @csrf

            <input type="text" name="task_title"
                placeholder="Title"
                class="w-full mb-2 p-2 bg-black rounded">

            <textarea name="task_description"
                placeholder="Description"
                class="w-full mb-2 p-2 bg-black rounded"></textarea>

            <input type="date" name="submission_date"
                class="w-full mb-2 p-2 bg-black rounded">

            <select name="project_id" class="w-full mb-2 p-2 bg-black rounded">
                @foreach($projects as $project)
                    <option value="{{ $project->project->id ?? $project->id }}">{{ $project->project->project_title ?? $project->project_title }}</option>
                @endforeach
            </select>
            <select name="status" class="w-full mb-2 p-2 bg-black rounded">
               <option value="pending">pending</option>
               <option value="in_progress">In Progress</option>
               <option value="completed">Completed</option>
            </select>

            <button class="bg-cyan-500 px-3 py-1 rounded" type="submit">Save</button>
        </form>
    </div>
</div>
