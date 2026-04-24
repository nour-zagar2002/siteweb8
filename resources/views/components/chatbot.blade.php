<style>
    /* Chatbot Container */
    .chatbot-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        font-family: 'Outfit', sans-serif;
    }

    /* Chatbot Toggle Button */
    .chatbot-toggle {
        width: 65px;
        height: 65px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        border-radius: 50%;
        border: none;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(229, 57, 53, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
        transition: all 0.3s ease;
        position: relative;
    }

    .chatbot-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(229, 57, 53, 0.5);
    }

    .chatbot-toggle.active {
        background: linear-gradient(135deg, #666, #888);
    }

    /* Notification Badge */
    .chatbot-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #FF9800;
        color: white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Chatbot Window */
    .chatbot-window {
        display: none;
        position: fixed;
        bottom: 110px;
        right: 30px;
        width: 400px;
        height: 550px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
        flex-direction: column;
        overflow: hidden;
    }

    .chatbot-window.open {
        display: flex;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Chatbot Header */
    .chatbot-header {
        background: linear-gradient(135deg, #E53935, #EF5350);
        color: white;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .chatbot-avatar {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .chatbot-header-info h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
    }

    .chatbot-header-info p {
        margin: 0;
        font-size: 12px;
        opacity: 0.9;
    }

    /* Chatbot Messages */
    .chatbot-messages {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: #f8f9fa;
    }

    .chatbot-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chatbot-messages::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .chatbot-messages::-webkit-scrollbar-thumb {
        background: #E53935;
        border-radius: 10px;
    }

    /* Message Bubble */
    .message {
        margin-bottom: 15px;
        display: flex;
        gap: 10px;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .message.user {
        flex-direction: row-reverse;
    }

    .message-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: linear-gradient(135deg, #E53935, #EF5350);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .message.user .message-avatar {
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
    }

    .message-content {
        max-width: 70%;
    }

    .message-bubble {
        background: white;
        padding: 12px 16px;
        border-radius: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        font-size: 14px;
        line-height: 1.5;
        white-space: pre-line;
    }

    .message.user .message-bubble {
        background: linear-gradient(135deg, #E53935, #EF5350);
        color: white;
    }

    .message-time {
        font-size: 11px;
        color: #999;
        margin-top: 5px;
        text-align: right;
    }

    .message.user .message-time {
        text-align: left;
    }

    /* Suggestions */
    .message-suggestions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .suggestion-btn {
        background: white;
        border: 2px solid #E53935;
        color: #E53935;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .suggestion-btn:hover {
        background: #E53935;
        color: white;
    }

    /* Typing Indicator */
    .typing-indicator {
        display: none;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .typing-indicator.active {
        display: flex;
    }

    .typing-dots {
        display: flex;
        gap: 4px;
        background: white;
        padding: 12px 16px;
        border-radius: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .typing-dots span {
        width: 8px;
        height: 8px;
        background: #E53935;
        border-radius: 50%;
        animation: typing 1.4s infinite;
    }

    .typing-dots span:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-dots span:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-10px); }
    }

    /* Chatbot Input */
    .chatbot-input {
        padding: 15px 20px;
        background: white;
        border-top: 1px solid #e0e0e0;
        display: flex;
        gap: 10px;
    }

    .chatbot-input input {
        flex: 1;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 25px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .chatbot-input input:focus {
        outline: none;
        border-color: #E53935;
    }

    .chatbot-send-btn {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chatbot-send-btn:hover {
        transform: scale(1.1);
    }

    .chatbot-send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .chatbot-window {
            width: calc(100vw - 30px);
            right: 15px;
            bottom: 100px;
            height: 500px;
        }

        .chatbot-container {
            right: 15px;
            bottom: 15px;
        }
    }
</style>

<div class="chatbot-container">
    <!-- Toggle Button -->
    <button class="chatbot-toggle" id="chatbotToggle">
        <i class="fas fa-comments"></i>
        <span class="chatbot-badge" id="chatbotBadge" style="display: none;">1</span>
    </button>

    <!-- Chatbot Window -->
    <div class="chatbot-window" id="chatbotWindow">
        <!-- Header -->
        <div class="chatbot-header">
            <div class="chatbot-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="chatbot-header-info">
                <h3>Assistant ISIMG</h3>
                <p>En ligne • Répond instantanément</p>
            </div>
        </div>

<!-- Messages -->
<div class="chatbot-messages" id="chatbotMessages">
    <!-- Message de bienvenue -->
    <div class="message">
        <div class="message-avatar">
            <i class="fas fa-robot"></i>
        </div>
        <div class="message-content">
            <div class="message-bubble">
                Bonjour <strong>{{ Auth::user()->name }}</strong> ! 👋

Je suis votre assistant bibliothèque. Comment puis-je vous aider aujourd'hui ?
            </div>
            <div class="message-suggestions">
                @if(Auth::user()->role === 'student')
                    <button class="suggestion-btn" onclick="sendSuggestion('Rechercher un livre')">Rechercher un livre</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Mes emprunts')">Mes emprunts</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Aide')">Aide</button>
                @elseif(Auth::user()->role === 'librarian')
                    <button class="suggestion-btn" onclick="sendSuggestion('Statistiques')">Statistiques</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Retards')">Retards</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Aide')">Aide</button>
                @elseif(Auth::user()->role === 'admin')
                    <button class="suggestion-btn" onclick="sendSuggestion('Statistiques')">Statistiques</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Bibliothécaires')">Bibliothécaires</button>
                    <button class="suggestion-btn" onclick="sendSuggestion('Aide')">Aide</button>
                @endif
            </div>
            <div class="message-time">{{ now()->format('H:i') }}</div>
        </div>
    </div>

    <!-- Typing Indicator -->
    <div class="typing-indicator" id="typingIndicator">
        <div class="message-avatar">
            <i class="fas fa-robot"></i>
        </div>
        <div class="typing-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>

        <!-- Input -->
        <div class="chatbot-input">
            <input 
                type="text" 
                id="chatbotInput" 
                placeholder="Posez votre question..."
                autocomplete="off"
            >
            <button class="chatbot-send-btn" id="chatbotSendBtn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<script>
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotSendBtn = document.getElementById('chatbotSendBtn');
    const typingIndicator = document.getElementById('typingIndicator');
    const chatbotBadge = document.getElementById('chatbotBadge');

    // Toggle Chatbot
    chatbotToggle.addEventListener('click', () => {
        chatbotWindow.classList.toggle('open');
        chatbotToggle.classList.toggle('active');
        chatbotBadge.style.display = 'none';
        
        if (chatbotWindow.classList.contains('open')) {
            chatbotInput.focus();
            scrollToBottom();
        }
    });

    // Send Message
    function sendMessage() {
        const message = chatbotInput.value.trim();
        if (!message) return;

        // Add user message
        addMessage('user', message);
        chatbotInput.value = '';

        // Show typing indicator
        typingIndicator.classList.add('active');
        scrollToBottom();

        // Send to server
        fetch('{{ route("chatbot.message") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            // Hide typing indicator
            typingIndicator.classList.remove('active');

            // Add bot response
            setTimeout(() => {
                addMessage('bot', data.reply, data.suggestions);
                scrollToBottom();
            }, 500);
        })
        .catch(error => {
            typingIndicator.classList.remove('active');
            addMessage('bot', 'Désolé, une erreur s\'est produite. 😔');
        });
    }

    // Add Message to Chat
    function addMessage(type, text, suggestions = []) {
        const time = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        const avatar = type === 'user' ? '{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}' : '<i class="fas fa-robot"></i>';

        let suggestionsHTML = '';
        if (suggestions.length > 0) {
            suggestionsHTML = '<div class="message-suggestions">';
            suggestions.forEach(suggestion => {
                suggestionsHTML += `<button class="suggestion-btn" onclick="sendSuggestion('${suggestion}')">${suggestion}</button>`;
            });
            suggestionsHTML += '</div>';
        }

        const messageHTML = `
            <div class="message ${type}">
                <div class="message-avatar">${avatar}</div>
                <div class="message-content">
                    <div class="message-bubble">${formatMessage(text)}</div>
                    ${suggestionsHTML}
                    <div class="message-time">${time}</div>
                </div>
            </div>
        `;

        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = messageHTML;
        chatbotMessages.insertBefore(tempDiv.firstElementChild, typingIndicator);
    }

    // Format Message (bold)
    function formatMessage(text) {
        return text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    }

    // Send Suggestion
    function sendSuggestion(text) {
        chatbotInput.value = text;
        sendMessage();
    }

    // Scroll to Bottom
    function scrollToBottom() {
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Event Listeners
    chatbotSendBtn.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    // Show badge if chatbot is closed
    setTimeout(() => {
        if (!chatbotWindow.classList.contains('open')) {
            chatbotBadge.style.display = 'flex';
        }
    }, 3000);
</script>