<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - GenZ AI Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-network {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-network min-h-screen flex items-center justify-center font-sans px-4 py-8">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-gray-100 p-8">
        
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Buat Akun Baru</h2>
            <p class="text-gray-500 text-sm mt-1">Bergabunglah dengan ruang kerja GenZ AI</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 bg-red-50 text-red-600 text-sm p-4 rounded-xl border border-red-100">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @yield('content')
        </form>

        <div class="mt-6 text-center text-sm text-gray-500">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-500 hover:underline transition-all">Masuk di sini</a>
        </div>

    </div>

</body>
</html>