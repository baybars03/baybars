// AI Coach Chat Interface
function sendMessage(event) {
    event.preventDefault();

    const input = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-btn');
    const messagesDiv = document.getElementById('chat-messages');
    const conversationIdInput = document.getElementById('conversation-id');
    const message = input.value.trim();

    if (!message) return;

    // Disable input while sending
    input.disabled = true;
    sendBtn.disabled = true;

    // Add user message to UI
    appendMessage('user', message);
    input.value = '';

    // Scroll to bottom
    messagesDiv.scrollTop = messagesDiv.scrollHeight;

    // Show typing indicator
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.className = 'flex justify-start';
    typingDiv.innerHTML = '<div class="bg-gray-100 rounded-2xl px-4 py-3"><div class="flex space-x-1"><div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div><div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div><div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div></div></div>';
    messagesDiv.appendChild(typingDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;

    // Send to server
    const formData = new URLSearchParams();
    formData.append('message', message);
    formData.append('conversation_id', conversationIdInput.value);

    fetch('/ai-koc/mesaj', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData.toString()
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        // Remove typing indicator
        const indicator = document.getElementById('typing-indicator');
        if (indicator) indicator.remove();

        if (data.error) {
            appendMessage('system', data.error);
        } else if (data.success) {
            appendMessage('assistant', data.response);
            if (data.conversation_id) {
                conversationIdInput.value = data.conversation_id;
            }
        }
    })
    .catch(function () {
        const indicator = document.getElementById('typing-indicator');
        if (indicator) indicator.remove();
        appendMessage('system', 'Baglanti hatasi olustu. Tekrar deneyin.');
    })
    .finally(function () {
        input.disabled = false;
        sendBtn.disabled = false;
        input.focus();
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    });
}

function appendMessage(role, content) {
    var messagesDiv = document.getElementById('chat-messages');
    var div = document.createElement('div');

    if (role === 'system') {
        div.className = 'flex justify-center';
        div.innerHTML = '<div class="bg-yellow-50 text-yellow-700 rounded-lg px-4 py-2 text-sm">' + escapeHtml(content) + '</div>';
    } else {
        var isUser = role === 'user';
        div.className = 'flex ' + (isUser ? 'justify-end' : 'justify-start');
        div.innerHTML = '<div class="max-w-[80%] ' + (isUser ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-800') + ' rounded-2xl px-4 py-3"><p class="text-sm whitespace-pre-wrap">' + escapeHtml(content) + '</p><span class="text-xs ' + (isUser ? 'text-primary-200' : 'text-gray-400') + ' mt-1 block">' + new Date().toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit' }) + '</span></div>';
    }

    messagesDiv.appendChild(div);
}

function startNewConversation() {
    fetch('/ai-koc/yeni-sohbet', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (data.success) {
            window.location.href = '/ai-koc?id=' + data.conversation_id;
        }
    });
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

// Auto-scroll to bottom on page load
document.addEventListener('DOMContentLoaded', function () {
    var messagesDiv = document.getElementById('chat-messages');
    if (messagesDiv) {
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }
});
