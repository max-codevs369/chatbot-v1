<footer class="flex-none bg-gradient-to-t from-white via-white to-transparent pt-4 pb-6 px-4">
    <div class="max-w-4xl mx-auto">
        <form id="chat-form" class="flex items-end gap-2 bg-white rounded-3xl shadow-[0_4px_25px_rgb(0,0,0,0.05)] border border-gray-200 p-2 focus-within:ring-2 focus-within:ring-blue-100 transition-all">

            <div class="relative flex items-center">
                <input type="file" id="file-attachment" class="hidden" accept="image/*, .pdf, .txt, .doc, .docx" />
                
                <label for="file-attachment" id="attachment-label" class="p-3 text-gray-400 hover:text-blue-600 transition-colors rounded-full hover:bg-gray-50 flex-none cursor-pointer" title="Lampirkan File">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                    </svg>
                </label>
            </div>

            <textarea id="prompt" rows="1" class="flex-1 max-h-32 bg-transparent px-2 py-3 text-gray-700 focus:outline-none placeholder-gray-400 resize-none overflow-y-auto leading-relaxed" placeholder="Tanyakan sesuatu..."></textarea>

            <button type="submit" id="send-btn" class="mb-1 mr-1 bg-gray-900 hover:bg-blue-600 text-white rounded-full p-2.5 transition-colors flex items-center justify-center w-10 h-10 flex-none disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M22 12L3 20V4L22 12ZM22 12H10"></path>
                </svg>
            </button>
        </form>

        <div class="flex justify-between items-center mt-3 text-[11px] text-gray-400 px-4">
            <span>GenZ AI dapat membuat kesalahan. Periksa kembali informasi penting.</span>
            <button id="clear-session-mobile" class="sm:hidden underline hover:text-gray-600">Clear Sesi</button>
        </div>
    </div>
</footer>