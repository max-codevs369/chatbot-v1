<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>GenZ AI Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-network {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeInUp 0.3s ease-out forwards;
        }
    </style>
</head>
<body class="bg-network h-screen flex flex-col font-sans text-gray-800">

    <header class="bg-white/90 backdrop-blur-sm shadow-sm border-b border-gray-200 flex-none z-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 shadow-md flex items-center justify-center border border-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-white">
                        <path d="M11.603 2.071a1.5 1.5 0 012.794 0l1.458 4.298c.186.546.602.962 1.148 1.148l4.298 1.458a1.5 1.5 0 010 2.794l-4.298 1.458a1.498 1.498 0 00-1.148 1.148l-1.458 4.298a1.5 1.5 0 01-2.794 0l-1.458-4.298a1.498 1.498 0 00-1.148-1.148l-4.298-1.458a1.5 1.5 0 010-2.794l4.298-1.458a1.498 1.498 0 001.148-1.148l1.458-4.298z" />
                    </svg>
                </div>
                <h1 class="text-xl font-semibold tracking-tight text-gray-900">GenZ AI</h1>
            </div>

            <div class="flex items-center gap-4">
                <button id="clear-session" class="hidden sm:flex items-center gap-2 text-xs font-medium text-gray-500 hover:text-red-600 transition-colors bg-gray-50 px-3 py-1.5 rounded-full border border-gray-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Bersihkan Sesi
                </button>
                
                @php
                    $name = auth()->user()->name ?? 'User';
                    $email = auth()->user()->email ?? 'user@enterprise.com';
                    $nameParts = explode(' ', $name);
                    $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                @endphp
                
                <div class="relative">
                    <button id="profile-btn" class="w-9 h-9 rounded-full bg-gray-800 text-white flex items-center justify-center font-bold shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all" title="{{ $name }}">
                        {{ $initials }}
                    </button>

                    <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg py-2 border border-gray-100 z-50 transform opacity-100 transition-all">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $email }}</p>
                        </div>
                        
                        <form method="POST" action="{{ route('logout') }}" class="mt-1">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Keluar Sistem
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-y-auto px-4 sm:px-6 py-6 w-full max-w-5xl mx-auto scroll-smooth" id="chat-container">
        
       @yield('content')

    </main>

    @include('components.footer')

    <script>
        const userInitials = '{{ $initials ?? "U" }}';
        const chatForm = document.getElementById('chat-form');
        const promptInput = document.getElementById('prompt');
        const chatContainer = document.getElementById('chat-container');
        const sendBtn = document.getElementById('send-btn');
        const welcomeMessage = document.getElementById('welcome-message');
        const clearBtn = document.getElementById('clear-session');
        const clearBtnMobile = document.getElementById('clear-session-mobile');

        const fileInput = document.getElementById('file-attachment');
        const attachmentLabel = document.getElementById('attachment-label');
        let selectedFile = null; 

        let currentConversationId = null; 

        const profileBtn = document.getElementById('profile-btn');
        const profileDropdown = document.getElementById('profile-dropdown');
        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profileDropdown.classList.toggle('hidden');
            });
            window.addEventListener('click', (e) => {
                if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                    profileDropdown.classList.add('hidden');
                }
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    selectedFile = this.files[0];
                    attachmentLabel.classList.remove('text-gray-400');
                    attachmentLabel.classList.add('text-blue-600', 'bg-blue-50');
                    promptInput.placeholder = `File terlampir: ${selectedFile.name}`;
                } else {
                    resetAttachment();
                }
            });
        }

        function resetAttachment() {
            selectedFile = null;
            if (fileInput) fileInput.value = '';
            if (attachmentLabel) {
                attachmentLabel.classList.remove('text-blue-600', 'bg-blue-50');
                attachmentLabel.classList.add('text-gray-400');
            }
            promptInput.placeholder = 'Tanyakan sesuatu...';
        }

        promptInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        promptInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault(); 
                if(this.value.trim() !== '' || selectedFile) {
                    chatForm.requestSubmit(); 
                }
            }
        });

        const resetSession = () => {
            currentConversationId = null;
            chatContainer.innerHTML = '';
            chatContainer.appendChild(welcomeMessage);
        };
        if (clearBtn) clearBtn.addEventListener('click', resetSession);
        if (clearBtnMobile) clearBtnMobile.addEventListener('click', resetSession);

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = promptInput.value.trim();

            if (!message && !selectedFile) return;

            if (welcomeMessage && welcomeMessage.parentNode) {
                welcomeMessage.remove();
            }

            let displayMessage = message;
            if (selectedFile) {
                const fileAttachmentText = `📎 [Lampiran: ${selectedFile.name}]`;
                displayMessage = message ? `${message}\n\n${fileAttachmentText}` : fileAttachmentText;
            }

            appendMessage('user', displayMessage);
            
            promptInput.value = '';
            promptInput.style.height = 'auto'; 
            resetAttachment(); 
            toggleLoading(true);

            try {
                const response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ 
                        prompt: displayMessage, 
                        conversation_id: currentConversationId 
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    currentConversationId = data.conversation_id;
                    appendMessage('model', data.response);
                } else {
                    appendMessage('model', 'Error: ' + (data.message || 'Terjadi kesalahan sistem.'));
                }
            } catch (error) {
                appendMessage('model', 'Koneksi terputus. Pastikan server lokal berjalan.');
            } finally {
                toggleLoading(false);
                setTimeout(() => promptInput.focus(), 10);
            }
        });

        function appendMessage(role, text) {
            const wrapper = document.createElement('div');
            wrapper.className = `mb-8 flex gap-3 sm:gap-4 w-full animate-fade-in ${role === 'user' ? 'justify-end flex-row-reverse' : 'justify-start'}`;
            
            let avatarHtml = '';
            if (role === 'model') {
                avatarHtml = `
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex-shrink-0 flex items-center justify-center font-bold border border-gray-100 bg-gradient-to-br from-blue-500 to-indigo-600 shadow-sm mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white">
                        <path d="M11.603 2.071a1.5 1.5 0 012.794 0l1.458 4.298c.186.546.602.962 1.148 1.148l4.298 1.458a1.5 1.5 0 010 2.794l-4.298 1.458a1.498 1.498 0 00-1.148 1.148l-1.458 4.298a1.5 1.5 0 01-2.794 0l-1.458-4.298a1.498 1.498 0 00-1.148-1.148l-4.298-1.458a1.5 1.5 0 010-2.794l4.298-1.458a1.498 1.498 0 001.148-1.148l1.458-4.298z" />
                    </svg>
                </div>`;
            } else {
                avatarHtml = `
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex-shrink-0 flex items-center justify-center font-bold shadow-sm text-sm bg-gray-800 text-white mt-1">
                    ${userInitials}
                </div>`;
            }

            const bubble = document.createElement('div');
            bubble.className = `max-w-[90%] sm:max-w-[80%] md:max-w-[70%] rounded-3xl px-5 py-3.5 shadow-sm text-[15px] leading-relaxed ${
                role === 'user' 
                ? 'bg-gray-100 text-gray-800 rounded-tr-sm border border-gray-200/50' 
                : 'bg-white border border-gray-100 text-gray-800 rounded-tl-sm shadow-[0_4px_20px_rgb(0,0,0,0.03)]'
            }`;
            
            let formattedText = text;
            formattedText = formattedText.replace(/</g, '&lt;').replace(/>/g, '&gt;');
            formattedText = formattedText.replace(/```(.*?)\n?(.*?)```/gs, function(match, lang, code) {
                let safeCode = code ? code.trim() : lang.trim(); 
                return `<div class="bg-gray-900 text-gray-100 p-4 rounded-xl my-3 font-mono text-sm overflow-x-auto shadow-inner"><pre><code>${safeCode}</code></pre></div>`;
            });
            formattedText = formattedText.replace(/\*\*(.*?)\*\*/g, '<strong class="font-semibold text-gray-900">$1</strong>');
            formattedText = formattedText.replace(/`([^`]+)`/g, '<code class="bg-gray-100 text-blue-600 px-1.5 py-0.5 rounded-md text-sm font-mono border border-gray-200">$1</code>');
            formattedText = formattedText.split('<div').map(part => {
                if (part.includes('class="bg-gray-900')) return '<div' + part; 
                return part.replace(/\n/g, '<br>');
            }).join('');
            
            bubble.innerHTML = formattedText;
            wrapper.innerHTML = avatarHtml;
            wrapper.appendChild(bubble);
            chatContainer.appendChild(wrapper);
            
            chatContainer.scrollTo({
                top: chatContainer.scrollHeight,
                behavior: 'smooth'
            });
        }

        function toggleLoading(isLoading) {
            promptInput.disabled = isLoading;
            sendBtn.disabled = isLoading;
            
            if (isLoading) {
                sendBtn.innerHTML = `<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;
            } else {
                sendBtn.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M22 12L3 20V4L22 12ZM22 12H10"></path>
                </svg>`;
            }
        }
    </script>
</body>
</html>