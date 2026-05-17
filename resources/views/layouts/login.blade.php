<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GenZ AI Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-network {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-network h-screen flex items-center justify-center font-sans px-4">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-gray-100 p-8">
        
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 shadow-md flex items-center justify-center border border-white mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-white">
                    <path d="M11.603 2.071a1.5 1.5 0 012.794 0l1.458 4.298c.186.546.602.962 1.148 1.148l4.298 1.458a1.5 1.5 0 010 2.794l-4.298 1.458a1.498 1.498 0 00-1.148 1.148l-1.458 4.298a1.5 1.5 0 01-2.794 0l-1.458-4.298a1.498 1.498 0 00-1.148-1.148l-4.298-1.458a1.5 1.5 0 010-2.794l4.298-1.458a1.498 1.498 0 001.148-1.148l1.458-4.298z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Selamat Datang</h2>
            <p class="text-gray-500 text-sm mt-1">Masuk ke ruang kerja GenZ AI Anda</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-50 text-red-600 text-sm p-3 rounded-xl border border-red-100 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-5">
            @yield('content')
        </form>

        <div class="mt-6 text-center text-sm text-gray-500">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-500 hover:underline transition-all">Daftar sekarang</a>
        </div>

    </div>

</body>
</html>