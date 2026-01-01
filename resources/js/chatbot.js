const chatbotToggle = document.getElementById('chatbot-toggle');
const chatbotWindow = document.getElementById('chatbot-window');
const chatbotMinimize = document.getElementById('chatbot-minimize');
const chatbotInput = document.getElementById('chatbot-input');
const chatbotSend = document.getElementById('chatbot-send');
const chatbotCancel = document.getElementById('chatbot-cancel');
const chatbotMessages = document.getElementById('chatbot-messages');
const chatIcon = document.getElementById('chat-icon');
const closeIcon = document.getElementById('close-icon');

let isOpen = false;
    let isBotResponding = false;
    let responseTimeout = null;
    let isFirstInput = true; // Track if it's the first user input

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
        
        // typing dots thing
        for (let i = 0; i < 3; i++) {
            const dot = document.createElement('span');
            dot.className = 'typing-dot';
            messageBubble.appendChild(dot);
        }
        
        messageDiv.appendChild(messageBubble);
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // remove typing dots lepas dapat response
    function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    // url to hyperlink untuk bot response
    function convertUrlsToLinks(text) {
        // First, convert email addresses to mailto links (must be done first to avoid conflicts)
        const emailRegex = /([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})/g;
        const emailPlaceholder = '___EMAIL_PLACEHOLDER___';
        const emailMap = new Map();
        let emailIndex = 0;
        
        // Replace emails with placeholders first
        text = text.replace(emailRegex, (email) => {
            const placeholder = `${emailPlaceholder}${emailIndex}`;
            emailMap.set(placeholder, email);
            emailIndex++;
            return placeholder;
        });
        
        // Convert URLs to links (won't match emails since they're placeholders now)
        const urlRegex = /(https?:\/\/[^\s<>"]+|www\.[^\s<>"]+|[a-zA-Z0-9][a-zA-Z0-9-]*\.[a-zA-Z]{2,}[^\s<>"]*)/g;
        text = text.replace(urlRegex, (url) => {
            // Skip if contains @ (shouldn't happen, but safety check)
            if (url.includes('@')) {
                return url;
            }
            
            let href = url;
            if (!href.startsWith('http://') && !href.startsWith('https://')) {
                href = 'https://' + href;
            }
            return `<a href="${href}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 hover:text-indigo-800 underline">${url}</a>`;
        });
        
        // Restore emails as mailto links
        emailMap.forEach((email, placeholder) => {
            text = text.replace(placeholder, `<a href="mailto:${email}" class="text-indigo-600 hover:text-indigo-800 underline">${email}</a>`);
        });
        
        return text;
    }

    // Sanitize HTML - only allow safe <a> tags for links (ni sumpah aku tk tahu ape)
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
                if (href && (href.startsWith('http://') || href.startsWith('https://') || href.startsWith('/') || href.startsWith('mailto:'))) {
                    // Set safe attributes
                    if (href.startsWith('mailto:')) {
                        // Email links - no target or rel needed
                        element.className = 'text-indigo-600 hover:text-indigo-800 underline';
                    } else {
                        // URL links - add target and rel
                        element.setAttribute('target', '_blank');
                        element.setAttribute('rel', 'noopener noreferrer');
                        element.className = 'text-indigo-600 hover:text-indigo-800 underline';
                    }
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
            messageParagraph.textContent = message;
        } else {
            messageParagraph.innerHTML = sanitizeHTML(message);
            
            // Add model indicator for bot messages (if available)
            if (window.lastUsedModel) {
                const modelIndicator = document.createElement('div');
                modelIndicator.className = 'text-xs text-gray-500 mt-1 italic';
                modelIndicator.textContent = `Model: ${window.lastUsedModel}`;
                messageBubble.appendChild(modelIndicator);
            }
        }
        
        messageBubble.appendChild(messageParagraph);
        messageDiv.appendChild(messageBubble);
        chatbotMessages.appendChild(messageDiv);
        
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    async function getBotResponse(userMessage) {
        try {
            const response = await fetch('/api/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    message: userMessage
                })
            });

            const data = await response.json();

            if (!response.ok) {
                if (data.error === 'RATE_LIMIT' || data.error === 'SERVICE_UNAVAILABLE') {
                    throw new Error(data.error);
                }
                throw new Error(data.message || 'API_ERROR');
            }

            // Filter out asterisks from response
            let filteredResponse = data.response.replace(/\*/g, '');
            
            // Store model for display (only set when we have a successful response)
            if (data.model) {
                window.lastUsedModel = data.model;
            } else {
                window.lastUsedModel = null;
            }
            
            return filteredResponse;
        } catch (error) {
            if (error.message === 'RATE_LIMIT' || error.message === 'SERVICE_UNAVAILABLE') {
                throw error;
            }
            throw new Error('API_ERROR');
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

        // Hide hint on first input
        if (isFirstInput) {
            const hintElement = document.getElementById('chatbot-hint');
            if (hintElement) {
                hintElement.style.display = 'none';
            }
            isFirstInput = false;
        }

        // Disable input
        isBotResponding = true;
        setInputEnabled(false);

        // Clear previous model name at start of new request
        window.lastUsedModel = null;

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
            
            // Add bot response (model name will be set in getBotResponse if successful)
            addMessage(botResponse, false);
        } catch (error) {
            console.error('Error:', error);
            hideTypingIndicator();
            
            // Clear model name on error (no successful response)
            window.lastUsedModel = null;
            
            // Check for specific error types
            const errorMessage = error.message || error.toString();
            
            if (errorMessage === 'RATE_LIMIT' || errorMessage === 'SERVICE_UNAVAILABLE') {
                // API is unavailable (rate limit, service down, etc.)
                addMessage('Maaf, Chatbot kami terdapat masalah teknikal buat masa ini. Sila hubungi kami di http://jfmnew.test/contact jika anda ada pertanyaan.', false);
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