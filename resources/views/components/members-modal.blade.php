<div id="memberModal" class="fixed inset-0 hidden bg-black/60 text-black flex items-center justify-center">

    <div class="bg-[#020617] p-6 rounded-xl w-96 text-white">
        <h2 class="text-xl mb-4">Project Member</h2>

        <form id="memberForm" method="post" action="{{ route('assign.store') }}">
            @csrf
            <input type="hidden" id="project_id" name="project_id">

            <select id="employees" name="employees[]" class="w-full mb-3 p-2 bg-black rounded text-black" multiple>
                <option>Select Team Member</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                @endforeach
            </select>
            <br>
            <br>

            <button class="bg-indigo-500 px-3 py-1 rounded" type="submit">Update</button>
        </form>
    </div>

</div>
