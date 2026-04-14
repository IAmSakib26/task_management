<header class="flex justify-between items-center p-5 border-b border-gray-800 bg-[#020617]">
    <h1 class="text-xl font-semibold">Dashboard</h1>

    <div class="flex items-center space-x-3">
        <span class="text-gray-400">Hello, {{ auth()->user()->full_name ?? 'User' }}</span>
        <div class="w-10 h-10 rounded-full bg-cyan-500 flex items-center justify-center">
            {{ strtoupper(substr(auth()->user()->full_name ?? 'U', 0, 1)) }}
        </div>
    </div>
</header>
