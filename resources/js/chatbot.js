const chatbotToggle = document.getElementById('chatbot-toggle');
const chatbotWindow = document.getElementById('chatbot-window');
const chatbotMinimize = document.getElementById('chatbot-minimize');
const chatbotInput = document.getElementById('chatbot-input');
const chatbotSend = document.getElementById('chatbot-send');
const chatbotCancel = document.getElementById('chatbot-cancel');
const chatbotMessages = document.getElementById('chatbot-messages');
const chatIcon = document.getElementById('chat-icon');
const closeIcon = document.getElementById('close-icon');

// Initialize Google Generative AI with API key from .env (passed via Blade)
const ai = new GoogleGenAI({ apiKey: ""});

// System instruction loaded from secure API endpoint
let systemInstruction = "";

// Load system instruction from secure API endpoint
async function loadSystemInstruction() {
    try {
        const response = await fetch('/api/chatbot-instruction');
        if (!response.ok) {
            throw new Error('Failed to load system instruction');
        }
        const data = await response.json();
        systemInstruction = data.instruction.trim(); // Remove any trailing whitespace
    } catch (error) {
        console.error('Failed to load system instruction:', error);
        // Fallback to default if file fails to load
        systemInstruction = "You are a Chatbot for this website, answer in bahasa malaysia and short answer. Any input you receive, you should answer 'Sorry! Our Chatbot is currently under maintenance. Contact us at http://jfmnew.test/contact to learn more.'";
    }
}

// Initialize system instruction when page loads
loadSystemInstruction();

let isOpen = false;
    let isBotResponding = false;
    let responseTimeout = null;

    // Toggle chat window
    function toggleChat() {
        isOpen = !isOpen;
        if (isOpen) {
            chatbotWindow.style.display = 'flex';
            chatbotWindow.classList.remove('hidden');
            chatIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        } else {
            chatbotWindow.style.display = 'none';
            chatbotWindow.classList.add('hidden');
            chatIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    }

    // Minimize chat window
    function minimizeChat() {
        isOpen = false;
        chatbotWindow.style.display = 'none';
        chatbotWindow.classList.add('hidden');
        chatIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
    }

    // Show typing indicator
    function showTypingIndicator() {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex justify-start';
        messageDiv.id = 'typing-indicator';
        
        const messageBubble = document.createElement('div');
        messageBubble.className = 'chat-bubble bot-bubble typing-indicator';
        
        // Create typing dots using createElement for security
        for (let i = 0; i < 3; i++) {
            const dot = document.createElement('span');
            dot.className = 'typing-dot';
            messageBubble.appendChild(dot);
        }
        
        messageDiv.appendChild(messageBubble);
        chatbotMessages.appendChild(messageDiv);
        
        // Scroll to bottom
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Hide typing indicator
    function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    // Convert plain URLs in text to clickable links
    function convertUrlsToLinks(text) {
        const urlRegex = /(https?:\/\/[^\s]+|www\.[^\s]+|[a-zA-Z0-9-]+\.[a-zA-Z]{2,}[^\s]*)/g;
        return text.replace(urlRegex, (url) => {
            let href = url;
            if (!href.startsWith('http://') && !href.startsWith('https://')) {
                href = 'https://' + href;
            }
            return `<a href="${href}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 hover:text-indigo-800 underline">${url}</a>`;
        });
    }

    // Sanitize HTML - only allow safe <a> tags for links, strip everything else
    function sanitizeHTML(html) {
        // First, convert plain URLs to links
        html = convertUrlsToLinks(html);
        
        // Create a temporary container to parse and sanitize
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = html;
        
        // Get all elements
        const allElements = tempDiv.querySelectorAll('*');
        
        // Process each element
        allElements.forEach(element => {
            const tagName = element.tagName.toLowerCase();
            
            if (tagName === 'a') {
                // Keep <a> tags but validate href
                const href = element.getAttribute('href');
                if (href && (href.startsWith('http://') || href.startsWith('https://') || href.startsWith('/'))) {
                    // Set safe attributes
                    element.setAttribute('target', '_blank');
                    element.setAttribute('rel', 'noopener noreferrer');
                    element.className = 'text-indigo-600 hover:text-indigo-800 underline';
                } else {
                    // Invalid href, convert to text
                    const textNode = document.createTextNode(element.textContent);
                    element.parentNode.replaceChild(textNode, element);
                }
            } else {
                // For all other tags, replace with their text content
                const textNode = document.createTextNode(element.textContent);
                element.parentNode.replaceChild(textNode, element);
            }
        });
        
        return tempDiv.innerHTML;
    }

    // Add message to chat
    function addMessage(message, isUser = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex ${isUser ? 'justify-end' : 'justify-start'}`;
        
        const messageBubble = document.createElement('div');
        messageBubble.className = `chat-bubble ${isUser ? 'user-bubble' : 'bot-bubble'}`;
        
        const messageParagraph = document.createElement('p');
        messageParagraph.className = `text-sm ${isUser ? 'text-white' : 'text-gray-800'}`;
        
        if (isUser) {
            // User messages: always use textContent for security
            messageParagraph.textContent = message;
        } else {
            // Bot messages: allow sanitized HTML (only links)
            messageParagraph.innerHTML = sanitizeHTML(message);
        }
        
        messageBubble.appendChild(messageParagraph);
        messageDiv.appendChild(messageBubble);
        chatbotMessages.appendChild(messageDiv);
        
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // gemini responses using @google/genai
    async function getBotResponse(userMessage) {
        // Ensure system instruction is loaded
        if (!systemInstruction) {
            await loadSystemInstruction();
        }
        
        try {
            const response = await ai.models.generateContent({
                model: "gemini-2.5-flash",
                contents: userMessage,
                config: {
                    systemInstruction: systemInstruction,
                    thinkingConfig: {
                        thinkingBudget: 0,
                    },
                }
            });
            return response.text;
        } catch (error) {
            // Check for specific error codes
            const errorMessage = error.message || error.toString();
            const errorCode = error.code || error.status || error.statusCode;
            
            // Check for rate limit (429) or other API errors
            if (errorCode === 429 || errorMessage.includes('429') || errorMessage.includes('rate limit') || errorMessage.includes('quota')) {
                throw new Error('RATE_LIMIT');
            }
            
            // Check for API unavailable errors
            if (errorCode === 503 || errorCode === 500 || errorMessage.includes('unavailable') || errorMessage.includes('service')) {
                throw new Error('SERVICE_UNAVAILABLE');
            }
            
            // Re-throw other errors
            throw error;
        }
    }

    // Enable/disable input
    function setInputEnabled(enabled) {
        chatbotInput.disabled = !enabled;
        chatbotSend.disabled = !enabled;
        
        if (enabled) {
            chatbotCancel.style.display = 'none';
            chatbotSend.style.display = 'flex';
        } else {
            chatbotCancel.style.display = 'flex';
            chatbotSend.style.display = 'none';
        }
    }

    // Cancel bot response
    function cancelResponse() {
        if (responseTimeout) {
            clearTimeout(responseTimeout);
            responseTimeout = null;
        }
        
        hideTypingIndicator();
        isBotResponding = false;
        setInputEnabled(true);
        chatbotInput.focus();
    }

    // Send message
    async function sendMessage() {
        const message = chatbotInput.value.trim();
        if (message === '' || isBotResponding) return;

        // Disable input
        isBotResponding = true;
        setInputEnabled(false);

        // Add user message
        addMessage(message, true);
        chatbotInput.value = '';

        // Show typing indicator
        showTypingIndicator();

        try {
            // Get AI response
            const botResponse = await getBotResponse(message);
            
            // Hide typing indicator
            hideTypingIndicator();
            
            // Add bot response
            addMessage(botResponse, false);
        } catch (error) {
            console.error('Error:', error);
            hideTypingIndicator();
            
            // Check for specific error types
            const errorMessage = error.message || error.toString();
            
            if (errorMessage === 'RATE_LIMIT' || errorMessage === 'SERVICE_UNAVAILABLE') {
                // API is unavailable (rate limit, service down, etc.)
                addMessage('Maaf, Chatbot kami terdapat masalah teknikal buat masa ini. Sila hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.', false);
            } else {
                // Other technical errors
                addMessage('Maaf, Terdapat masalah teknikal. Sila cuba lagi atau hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.', false);
            }
        } finally {
            // Re-enable input
            isBotResponding = false;
            setInputEnabled(true);
            if (responseTimeout) {
                clearTimeout(responseTimeout);
                responseTimeout = null;
            }
        }
    }

    // Event listeners
    chatbotToggle.addEventListener('click', toggleChat);
    chatbotMinimize.addEventListener('click', minimizeChat);
    chatbotSend.addEventListener('click', sendMessage);
    chatbotCancel.addEventListener('click', cancelResponse);
    
chatbotInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !isBotResponding) {
        sendMessage();
    }
});