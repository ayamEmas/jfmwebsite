<!-- Chatbot UI -->
<div id="chatbot-container" class="fixed bottom-6 right-6 z-50">
    <!-- Chat Button -->
    <button id="chatbot-toggle" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-full p-4 shadow-lg transition-all duration-300 hover:scale-110">
        <svg id="chat-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
        <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Chat Window -->
    <div id="chatbot-window" class="hidden absolute bottom-20 right-0 w-80 md:w-96 h-130 bg-white rounded-lg shadow-2xl" style="display: none;">
        <div class="flex flex-col h-full">
        <!-- Chat Header -->
        <div class="bg-indigo-600 text-white p-4 rounded-t-lg flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="font-semibold text-lg">Chatbot AI - JFM Corporation</h3>
            </div>
            <button id="chatbot-minimize" class="text-white hover:text-gray-200 transition-colors">
                <svg width="20px" height="20px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"><path fill="#ffffff" d="M104.704 338.752a64 64 0 0 1 90.496 0l316.8 316.8 316.8-316.8a64 64 0 0 1 90.496 90.496L557.248 791.296a64 64 0 0 1-90.496 0L104.704 429.248a64 64 0 0 1 0-90.496z"/></svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <!-- Welcome Message -->
            <div class="flex justify-start">
                <div class="chat-bubble bot-bubble">
                    <p class="text-gray-800 text-sm">Selamat Datang ke Website JFM Corporation Sdn Bhd! Bagaimana saya boleh membantu anda hari ini?</p>
                </div>
            </div>
            <!-- Hint Message (disappears on first input) -->
            <div id="chatbot-hint" class="flex justify-center pt-4">
                <div class="bg-gray-100 border border-gray-200 rounded-lg p-3 max-w-xs">
                    <p class="text-gray-500 text-xs text-center">Jika Chatbot AI tidak dapat menjawab pertanyaan anda, sila hubungi kami di <a href="{{ route('contactus') }}" class="text-indigo-600 hover:text-indigo-800 underline">http://jfmnew.test/contact</a></p>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="border-t border-gray-200 p-4 bg-white rounded-b-lg">
            <div class="flex space-x-2">
                <input 
                    type="text" 
                    id="chatbot-input" 
                    placeholder="Taip mesej anda di sini..." 
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm disabled:bg-gray-100 disabled:cursor-not-allowed"
                >
                <button 
                    id="chatbot-cancel" 
                    class="hidden bg-gray-500 hover:bg-gray-600 text-white rounded-lg px-4 py-2 transition-colors duration-200 items-center justify-center"
                    style="display: none;"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                <button 
                    id="chatbot-send" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg px-4 py-2 transition-colors duration-200 flex items-center justify-center disabled:bg-gray-400 disabled:cursor-not-allowed"
                >
                    <svg class="w-5 h-5 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </div>
        </div>
    </div>
</div>

<style>
    .chat-bubble {
        padding: 10px 14px;
        max-width: 75%;
        word-wrap: break-word;
    }
    
    .bot-bubble {
        background-color: #e5e7eb;
        color: #1f2937;
        margin-left: 0;
        border-radius: 12px 12px 12px 0; /* top-left, top-right, bottom-right rounded, bottom-left sharp */
    }
    
    .user-bubble {
        background-color: #4f46e5;
        color: #ffffff;
        margin-right: 0;
        border-radius: 12px 12px 0 12px; /* top-left, top-right, bottom-left rounded, bottom-right sharp */
    }
    
    /* Typing indicator */
    .typing-indicator {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 12px 12px;
    }
    
    .typing-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #6b7280;
        animation: typing 1.4s infinite;
    }
    
    .typing-dot:nth-child(2) {
        animation-delay: 0.2s;
    }
    
    .typing-dot:nth-child(3) {
        animation-delay: 0.4s;
    }
    
    @keyframes typing {
        0%, 60%, 100% {
            transform: translateY(0);
            opacity: 0.7;
        }
        30% {
            transform: translateY(-10px);
            opacity: 1;
        }
    }
</style>

