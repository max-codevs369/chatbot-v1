@extends('layouts.chat')

@section('content')
    <div class="flex flex-col items-center justify-center h-full text-center space-y-5 animate-fade-in" id="welcome-message">
        <div class="w-20 h-20 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-full flex items-center justify-center shadow-[0_0_40px_rgba(59,130,246,0.15)] border border-blue-100">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-10 h-10 text-blue-600">
                <path d="M11.603 2.071a1.5 1.5 0 012.794 0l1.458 4.298c.186.546.602.962 1.148 1.148l4.298 1.458a1.5 1.5 0 010 2.794l-4.298 1.458a1.498 1.498 0 00-1.148 1.148l-1.458 4.298a1.5 1.5 0 01-2.794 0l-1.458-4.298a1.498 1.498 0 00-1.148-1.148l-4.298-1.458a1.5 1.5 0 010-2.794l4.298-1.458a1.498 1.498 0 001.148-1.148l1.458-4.298z" />
            </svg>
        </div>
        <div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-2">Bagaimana saya bisa membantu hari ini?</h2>
            <p class="text-gray-500 max-w-md mx-auto text-sm">Ketikkan instruksi, kode, atau pertanyaan. AI akan menyelesaikannya dengan presisi tinggi.</p>
        </div>
    </div>
@endsection