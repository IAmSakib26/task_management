<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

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
            border-color: #a78bfa;
            box-shadow: 0 0 10px #a78bfa, 0 0 20px #6366f1;
        }

        .neon-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
        }

        .neon-button {
            background: linear-gradient(90deg, #6366f1, #a78bfa);
        }

        .neon-button:hover {
            box-shadow: 0 0 15px #a78bfa, 0 0 30px #6366f1;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen text-white">

<div class="neon-card p-8 rounded-2xl shadow-2xl w-full max-w-md">

    <h2 class="text-3xl font-bold text-center mb-6 text-purple-400">
        Welcome Back
    </h2>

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

    <form method="POST" action="{{ route('post.login') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <input type="email" name="email" placeholder="Email"
            value="{{ old('email') }}"
            class="neon-input w-full p-3 rounded-lg outline-none">

        <!-- Password -->
        <input type="password" name="password" placeholder="Password"
            class="neon-input w-full p-3 rounded-lg outline-none">

        <!-- Remember -->
        <div class="flex items-center justify-between text-sm text-gray-400">
            <label class="flex items-center space-x-2">
                <input type="checkbox" name="remember" class="accent-purple-500">
                <span>Remember me</span>
            </label>

            <a href="#" class="text-purple-400 hover:underline">
                Forgot password?
            </a>
        </div>

        <!-- Submit -->
        <button type="submit"
            class="neon-button w-full py-3 rounded-lg font-semibold transition duration-300">
            Login
        </button>
    </form>

    <p class="text-center text-gray-400 mt-4 text-sm">
        Don’t have an account?
        <a href="{{ route('registration') }}" class="text-purple-400 hover:underline">Register</a>
    </p>

</div>

</body>
</html>
