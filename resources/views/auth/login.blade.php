<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internal Access - DINELOGIQ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        body { font-family: 'Lato', sans-serif; background-color: #171414; }
        .title-font { font-family: 'Cinzel', serif; }
        .input-dark { background-color: #333333; color: #FFFFFF; border: 1px solid #444444; }
        .input-dark:focus { border-color: #7F0017; outline: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden bg-[#181414]">

    <!-- Decorative background elements matching DINELOGIQ aesthetic -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#7F0017]/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#FFF1C7]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md bg-[#262626] rounded-3xl shadow-2xl overflow-hidden border border-white/10 relative z-10 p-8 sm:p-10">
        <!-- Top Crimson Accent Accentuation -->
        <div class="absolute -top-12 -right-12 w-28 h-28 bg-[#7F0017] rounded-full pointer-events-none"></div>

        <div class="text-center mb-8 relative">
            <img src="{{ asset('img/Logo/Logo-Pure.png') }}" alt="Dinelogiq Logo" class="w-20 mx-auto mb-3 drop-shadow-md">
            <h1 class="title-font text-2xl font-bold tracking-widest text-[#FFF1C7]">INTERNAL ACCESS</h1>
            <p class="text-xs text-gray-400 mt-1 uppercase tracking-wider font-semibold">Authorized Personnel Only</p>
        </div>

        @if(session('error'))
            <div class="mb-5 p-3.5 bg-red-950/80 border border-red-800 text-red-200 text-xs font-bold rounded-xl text-center">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-5 p-3.5 bg-emerald-950/80 border border-emerald-800 text-emerald-200 text-xs font-bold rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3.5 bg-red-950/80 border border-red-800 text-red-200 text-xs font-bold rounded-xl">
                @foreach($errors->all() as $error)
                    <p class="text-center">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-envelope mr-1.5 text-gray-400"></i> Identity Email
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus
                       placeholder="admin@dinelogiq.com" 
                       class="w-full rounded-xl input-dark px-4 py-3 text-sm font-medium transition focus:ring-1 focus:ring-[#7F0017]">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-lock mr-1.5 text-gray-400"></i> Password
                </label>
                <div class="relative">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="••••••••••••" 
                           class="w-full rounded-xl input-dark px-4 py-3 text-sm font-medium pr-11 transition focus:ring-1 focus:ring-[#7F0017]">
                    <button type="button" 
                            onclick="togglePasswordVisibility()" 
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white transition">
                        <i id="toggleIcon" class="fa-regular fa-eye text-sm"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-gray-300">
                    <input type="checkbox" name="remember" class="rounded bg-[#333333] border-gray-600 text-[#7F0017] focus:ring-0">
                    <span>Remember session</span>
                </label>
                <span class="text-gray-500 font-mono text-[11px]"><i class="fa-solid fa-shield-halved"></i> 256-bit SSL</span>
            </div>

            <div class="pt-3">
                <button type="submit" 
                        class="w-full py-3.5 px-6 bg-[#7F0017] hover:bg-[#BC002C] text-white text-sm font-bold rounded-2xl transition shadow-lg flex items-center justify-center gap-2 tracking-wider">
                    <i class="fa-solid fa-right-to-bracket text-sm"></i>
                    <span>AUTHENTICATE</span>
                </button>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-white/5 text-center">
            <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-white transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[11px]"></i> Return to Dining Experience
            </a>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
