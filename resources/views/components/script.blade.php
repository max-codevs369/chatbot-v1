<script>
    // const userInitials = '{{ $initials }}';

    const chatForm = document.getElementById('chat-form');
    const promptInput = document.getElementById('prompt');
    const chatContainer = document.getElementById('chat-container');
    const sendBtn = document.getElementById('send-btn');
    const welcomeMessage = document.getElementById('welcome-message');
    const clearBtn = document.getElementById('clear-session');
    const clearBtnMobile = document.getElementById('clear-session-mobile');

    let currentConversationId = null;

    const profileBtn = document.getElementById('profile-btn');
    const profileDropdown = document.getElementById('profile-dropdown');

    profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        profileDropdown.classList.toggle('hidden');
    });

    window.addEventListener('click', (e) => {
        if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
            profileDropdown.classList.add('hidden');
        }
    });

    promptInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    promptInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if (this.value.trim() !== '') chatForm.dispatchEvent(new Event('submit'));
        }
    });

    const resetSession = () => {
        currentConversationId = null;
        chatContainer.innerHTML = '';
        chatContainer.appendChild(welcomeMessage);
    };

    clearBtn.addEventListener('click', resetSession);
    clearBtnMobile.addEventListener('click', resetSession);

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = promptInput.value.trim();
        if (!message) return;

        if (welcomeMessage.parentNode) {
            welcomeMessage.remove();
        }

        appendMessage('user', message);

        promptInput.value = '';
        promptInput.style.height = 'auto';
        toggleLoading(true);

        try {
            const response = await fetch('/api/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    prompt: message,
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
            setTimeout(() => promptInput.focus(), 10);
        }
    }
</script>