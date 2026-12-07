<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Canobs Global Travel and Tours Limited</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { DEFAULT: '#0B3D91', 600: '#093379', 700: '#072961' },
                        dark: { DEFAULT: '#071B33' },
                        gold: { DEFAULT: '#C9A84C', light: '#E1C072', dark: '#A88A3E' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans min-h-screen flex items-center justify-center" style="background-image:radial-gradient(circle at 15% 15%, rgba(11,61,145,0.08), transparent 40%), radial-gradient(circle at 85% 85%, rgba(201,168,76,0.12), transparent 40%);">
    <div class="w-full max-w-md px-6">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-3 mb-4" aria-label="Canobs Global Travel and Tours Limited">
                <img src="{{ asset('images/canobs/logo.png') }}" alt="" width="520" height="475" class="w-20 h-auto" decoding="async">
                <span class="leading-tight">
                    <span class="block font-extrabold tracking-[0.18em] text-dark text-lg">CANOBS</span>
                    <span class="block text-[0.6rem] font-semibold tracking-[0.16em] text-gray-500 mt-1">GLOBAL TRAVEL &amp; TOURS</span>
                </span>
            </a>
            <p class="text-gray-500 text-sm">Admin Dashboard Login</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>

                <div class="flex items-center mb-6">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-primary focus:ring-primary">
                    <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
                </div>

                <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl font-semibold hover:bg-primary-600 transition-colors">
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-gray-500 text-xs mt-6">
            &copy; {{ date('Y') }} Canobs Global Travel and Tours Limited. All Rights Reserved.
        </p>
    </div>
</body>
</html>
