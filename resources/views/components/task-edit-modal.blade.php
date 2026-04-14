<div id="editModal" class="fixed inset-0 hidden bg-black/60 flex items-center justify-center">

    <div class="bg-[#020617] p-6 rounded-xl w-96">
        <h2 class="text-xl mb-4">Edit Task</h2>

        <form id="createForm" action="{{ route('tasks.update') }}" method="post">
            @csrf
            <input type="hidden" id="task_id" name="task_id">

            <select name="status" class="w-full mb-2 p-2 bg-black rounded">
               <option value="pending">pending</option>
               <option value="in_progress">In Progress</option>
               <option value="completed">Completed</option>
            </select>

            <button class="bg-cyan-500 px-3 py-1 rounded" type="submit">update</button>
        </form>
    </div>
</div>
