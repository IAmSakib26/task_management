<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: radial-gradient(circle at top, #0f172a, #020617);
        }

        .neon-input {
            background: #020617;
            border: 1px solid #1e293b;
            transition: 0.3s;
        }

        .neon-input:focus {
            border-color: #22d3ee;
            box-shadow: 0 0 10px #22d3ee, 0 0 20px #22d3ee;
        }

        .neon-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
        }

        .neon-button {
            background: linear-gradient(90deg, #06b6d4, #6366f1);
        }

        .neon-button:hover {
            box-shadow: 0 0 15px #6366f1, 0 0 30px #06b6d4;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen text-white">

<div class="neon-card p-8 rounded-2xl shadow-2xl w-full max-w-md">

    <h2 class="text-3xl font-bold text-center mb-6 text-cyan-400">
        Create Account
    </h2>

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

    <form method="POST" action="{{ route('post.registration') }}" class="space-y-4">
        @csrf

        <!-- Full Name -->
        <input type="text" name="full_name" placeholder="Full Name"
            value="{{ old('full_name') }}"
            class="neon-input w-full p-3 rounded-lg outline-none">

        <!-- Email -->
        <input type="email" name="email" placeholder="Email"
            value="{{ old('email') }}"
            class="neon-input w-full p-3 rounded-lg outline-none">

        <!-- Password -->
        <input type="password" name="password" placeholder="Password"
            class="neon-input w-full p-3 rounded-lg outline-none">

        <!-- Role -->
        <select name="role" class="neon-input w-full p-3 rounded-lg outline-none">
            <option value="employee">Employee</option>
            <!-- <option value="admin">Admin</option> -->
            <option value="project_manager">Project Manager</option>
        </select>

        <!-- Submit -->
        <button type="submit"
            class="neon-button w-full py-3 rounded-lg font-semibold transition duration-300">
            Register
        </button>
    </form>

    <p class="text-center text-gray-400 mt-4 text-sm">
        Already have an account?
        <a href="/login" class="text-cyan-400 hover:underline">Login</a>
    </p>

</div>

</body>
</html>
