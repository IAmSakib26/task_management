<aside class="w-64 bg-[#020617] border-r border-gray-800 p-5">

    <h2 class="text-2xl font-bold text-cyan-400 mb-8">TaskFlow</h2>

    <nav class="space-y-3">
        <a href="{{ route('dashboard') }}" class="block p-2 rounded-lg hover:bg-gray-800">🏠 Dashboard</a>
        <a href="{{ route('tasks.index') }}" class="block p-2 rounded-lg hover:bg-gray-800">📋 Tasks</a>
        @if(Auth::user()->role == 'project_manager')
            <a href="{{ route('projects.index') }}" class="block p-2 rounded-lg hover:bg-gray-800">📁 Projects</a>
        @endif
        <a href="{{ route('logout') }}" class="block p-2 rounded-lg hover:bg-gray-800">🚫 Log Out</a>
    </nav>

</aside>
