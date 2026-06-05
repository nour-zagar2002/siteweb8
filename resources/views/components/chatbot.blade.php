<div id="chatbot-container" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;">

    {{-- Bouton flottant --}}
    <button id="chatbot-toggle" style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #1E88E5, #42A5F5); border: none; box-shadow: 0 8px 20px rgba(30, 136, 229, 0.4); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; position: relative;">
        <i class="fas fa-robot" style="font-size: 28px; color: white;"></i>
        <span id="chatbot-badge" style="position: absolute; top: -4px; right: -4px; width: 18px; height: 18px; background: #E53935; border-radius: 50%; font-size: 10px; color: white; display: flex; align-items: center; justify-content: center; border: 2px solid white;">1</span>
    </button>

    {{-- Fenêtre de chat --}}
    <div id="chatbot-window" style="display: none; position: absolute; bottom: 80px; right: 0; width: 380px; height: 520px; background: white; border-radius: 20px; box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2); flex-direction: column; overflow: hidden;">

        {{-- Header --}}
        <div style="background: linear-gradient(135deg, #1E88E5, #42A5F5); padding: 18px 20px; color: white; display: flex; justify-content: space-between; align-items: center; border-radius: 20px 20px 0 0;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-robot" style="font-size: 18px; color: white;"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-weight: 800; font-size: 15px;">Assistant QRBooks</h3>
                    <p id="chatbot-status" style="margin: 0; font-size: 11px; opacity: 0.8;">En ligne · Répond instantanément</p>
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <button id="chatbot-clear" style="background: rgba(255,255,255,0.2); border: none; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; color: white; font-size: 12px; display: flex; align-items: center; justify-content: center;" title="Effacer l'historique">
                    <i class="fas fa-trash"></i>
                </button>
                <button id="chatbot-close" style="background: rgba(255,255,255,0.2); border: none; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; color: white; font-size: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        {{-- Messages --}}
        <div id="chatbot-messages" style="flex: 1; padding: 16px; overflow-y: auto; background: #f0f2f5;"></div>

        {{-- Input --}}
        <form id="chatbot-form" style="padding: 12px 15px; background: white; border-top: 1px solid #e8e8e8; display: flex; gap: 10px; align-items: center;">
            <input type="text" id="chatbot-input" placeholder="Posez votre question..." style="flex: 1; padding: 11px 18px; border: 2px solid #e0e0e0; border-radius: 24px; font-size: 14px; outline: none; transition: border-color 0.3s; font-family: inherit;" required>
            <button type="submit" id="chatbot-send" style="width: 42px; height: 42px; background: linear-gradient(135deg, #1E88E5, #42A5F5); border: none; border-radius: 50%; cursor: pointer; color: white; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;" title="Envoyer">
                <i class="fas fa-paper-plane" style="font-size: 16px;"></i>
            </button>
        </form>
    </div>
</div>

<style>
#chatbot-messages::-webkit-scrollbar { width: 5px; }
#chatbot-messages::-webkit-scrollbar-track { background: transparent; }
#chatbot-messages::-webkit-scrollbar-thumb { background: #bbb; border-radius: 10px; }
#chatbot-messages::-webkit-scrollbar-thumb:hover { background: #999; }

#chatbot-toggle:hover { transform: scale(1.1); box-shadow: 0 10px 25px rgba(30, 136, 229, 0.4); }
#chatbot-send:hover { transform: scale(1.1); box-shadow: 0 6px 20px rgba(30, 136, 229, 0.4); }

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(30, 136, 229, 0.4); }
    70% { box-shadow: 0 0 0 12px rgba(30, 136, 229, 0); }
    100% { box-shadow: 0 0 0 0 rgba(30, 136, 229, 0); }
}

.bot-typing-dots {
    display: flex; gap: 4px; padding: 12px 16px;
}
.bot-typing-dots span {
    width: 8px; height: 8px; background: #bbb; border-radius: 50%;
    animation: dotBounce 1.4s infinite ease-in-out both;
}
.bot-typing-dots span:nth-child(1) { animation-delay: -0.32s; }
.bot-typing-dots span:nth-child(2) { animation-delay: -0.16s; }

@keyframes dotBounce {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1.0); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('chatbot-toggle');
    const windowEl = document.getElementById('chatbot-window');
    const close = document.getElementById('chatbot-close');
    const clearBtn = document.getElementById('chatbot-clear');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const messagesDiv = document.getElementById('chatbot-messages');
    const sendBtn = document.getElementById('chatbot-send');
    const badge = document.getElementById('chatbot-badge');
    let unreadCount = parseInt(badge.textContent) || 0;
    let firstMessage = true;

    // Persistance de l'état et des messages
    const STORAGE_KEY = 'chatbot_open';
    const MESSAGES_KEY = 'chatbot_messages';
    let chatHistory = [];

    // Restaurer l'état au chargement
    const isOpen = localStorage.getItem(STORAGE_KEY) === 'true';
    if (isOpen) {
        windowEl.style.display = 'flex';
    }

    // Restaurer l'historique des messages
    const savedMessages = localStorage.getItem(MESSAGES_KEY);
    if (savedMessages) {
        try {
            chatHistory = JSON.parse(savedMessages);
            chatHistory.forEach(msg => {
                addMessageToDOM(msg.text, msg.sender, msg.time);
            });
        } catch (e) {
            console.error('Erreur lors de la restauration des messages', e);
        }
    }

    // Sauvegarder l'historique
    function saveMessages() {
        localStorage.setItem(MESSAGES_KEY, JSON.stringify(chatHistory));
    }

    // Ajouter un message à l'interface (sans sauvegarde)
    function addMessageToDOM(text, sender, time) {
        const wrapper = document.createElement('div');
        wrapper.style.cssText = 'margin-bottom: 14px; display: flex; align-items: flex-end; gap: 8px;' +
            (sender === 'user' ? 'flex-direction: row-reverse;' : '');

        const avatarHTML = sender === 'bot'
            ? '<div style="width: 34px; height: 34px; background: linear-gradient(135deg, #1E88E5, #42A5F5); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 15px;">🤖</div>'
            : '<div style="width: 34px; height: 34px; background: linear-gradient(135deg, #43A047, #66BB6A); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 15px;">👤</div>';

        const safeText = escapeHtml(text);
        const formattedText = safeText.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');

        const bubbleHTML = sender === 'bot'
            ? `<div style="background: white; padding: 12px 16px; border-radius: 16px; border-bottom-left: 4px; max-width: 85%; box-shadow: 0 2px 8px rgba(0,0,0,0.06); font-size: 13.5px; line-height: 1.6; color: #333;">${formattedText}</div>`
            : `<div style="background: linear-gradient(135deg, #1E88E5, #42A5F5); padding: 12px 16px; border-radius: 16px; border-bottom-right: 4px; max-width: 85%; font-size: 13.5px; line-height: 1.6; color: white;">${formattedText}</div>`;

        wrapper.innerHTML = avatarHTML + bubbleHTML;

        const infoRow = document.createElement('div');
        infoRow.style.cssText = 'display: flex; justify-content: ' + (sender === 'user' ? 'flex-end' : 'flex-start') + '; margin-top: 2px; margin-' + (sender === 'user' ? 'right' : 'left') + ': 42px;';

        const timeSpan = document.createElement('span');
        timeSpan.style.cssText = 'font-size: 10px; color: #999;';
        timeSpan.textContent = time;
        infoRow.appendChild(timeSpan);

        const outerDiv = document.createElement('div');
        outerDiv.appendChild(wrapper);
        outerDiv.appendChild(infoRow);
        outerDiv.style.animation = 'fadeInUp 0.3s ease';

        messagesDiv.appendChild(outerDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    // Ajouter un message et sauvegarder
    function addMessage(text, sender) {
        const time = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        addMessageToDOM(text, sender, time);
        chatHistory.push({ text, sender, time });
        saveMessages();
    }

    // Ouvrir/Fermer avec persistance
    toggle.addEventListener('click', function() {
        if (windowEl.style.display === 'flex') {
            windowEl.style.display = 'none';
            localStorage.setItem(STORAGE_KEY, 'false');
        } else {
            windowEl.style.display = 'flex';
            unreadCount = 0;
            badge.textContent = '';
            badge.style.display = 'none';
            localStorage.setItem(STORAGE_KEY, 'true');
            // Auto welcome
            if (messagesDiv.children.length === 0) {
                showWelcomeMessage();
            }
        }
    });

    close.addEventListener('click', function() {
        windowEl.style.display = 'none';
        localStorage.setItem(STORAGE_KEY, 'false');
    });

    // Effacer l'historique
    clearBtn.addEventListener('click', function() {
        if (confirm('Effacer toute la conversation ?')) {
            messagesDiv.innerHTML = '';
            chatHistory = [];
            saveMessages();
            showWelcomeMessage();
        }
    });

    // Touche Entrée pour envoyer (Shift+Entrée = nouvelle ligne)
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit', { cancelable: true }));
        }
    });

    // Envoyer message
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const message = input.value.trim();
        if (!message) return;

        addMessage(message, 'user');
        input.value = '';
        input.style.borderColor = '#e0e0e0';
        sendBtn.disabled = true;
        sendBtn.style.opacity = '0.6';

        // Typing indicator
        const typingId = showTyping();

        try {
            const response = await fetch('{{ route('chatbot.chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            document.getElementById(typingId)?.remove();

            if (response.ok && data.success) {
                addMessage(data.message, 'bot');
            } else {
                addMessage(data.message || 'Désolé, une erreur s\'est produite.', 'bot');
            }
        } catch (error) {
            document.getElementById(typingId)?.remove();
            addMessage('Erreur de connexion. Veuillez réessayer.', 'bot');
        }

        sendBtn.disabled = false;
        sendBtn.style.opacity = '1';
        input.focus();
    });

    function showWelcomeMessage() {
        // Pas de message de bienvenue automatique
    }

    function showTyping() {
        const id = 'typing-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.style.animation = 'fadeInUp 0.3s ease';
        div.innerHTML = `
            <div style="display: flex; align-items: flex-end; gap: 8px; margin-bottom: 14px;">
                <div style="width: 34px; height: 34px; background: linear-gradient(135deg, #1E88E5, #42A5F5); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 15px;">🤖</div>
                <div style="background: white; padding: 14px 18px; border-radius: 16px; border-bottom-left: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                    <div class="bot-typing-dots"><span></span><span></span><span></span></div>
                </div>
            </div>`;
        messagesDiv.appendChild(div);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
        return id;
    }

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value;
        return div.innerHTML;
    }

    // Notification badge sur nouveau message non lu
    setTimeout(() => {
        if (firstMessage && !windowEl.style.display || windowEl.style.display === 'none') {
            badge.style.display = 'flex';
            badge.textContent = unreadCount;
        }
    }, 1000);

    // Effacer les messages lors de la déconnexion
    const logoutForm = document.querySelector('form[action="{{ route('logout') }}"]');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function() {
            localStorage.removeItem(MESSAGES_KEY);
            localStorage.removeItem(STORAGE_KEY);
        });
    }
});
</script>