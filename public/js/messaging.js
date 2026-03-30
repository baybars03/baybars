// Direct Messaging System
function sendDirectMessage(event) {
    event.preventDefault();

    var input = document.getElementById('msg-input');
    var receiverId = document.getElementById('receiver-id').value;
    var content = input.value.trim();

    if (!content) return;

    var formData = new URLSearchParams();
    formData.append('receiver_id', receiverId);
    formData.append('content', content);

    input.value = '';

    fetch('/mesajlar/gonder', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData.toString()
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (data.success) {
            appendDirectMessage(data.content, data.created_at, true, data.message_id);
            document.getElementById('last-msg-id').value = data.message_id;
        }
    })
    .catch(function () {
        // Silently fail, message will appear on next poll
    });
}

function appendDirectMessage(content, time, isMine, msgId) {
    var area = document.getElementById('message-area');
    var div = document.createElement('div');
    div.className = 'flex ' + (isMine ? 'justify-end' : 'justify-start');
    div.setAttribute('data-msg-id', msgId || '');
    div.innerHTML = '<div class="max-w-[70%] ' + (isMine ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-800') + ' rounded-2xl px-4 py-2"><p class="text-sm">' + escapeHtml(content) + '</p><span class="text-xs ' + (isMine ? 'text-primary-200' : 'text-gray-400') + ' mt-0.5 block">' + time + '</span></div>';
    area.appendChild(div);
    area.scrollTop = area.scrollHeight;
}

function pollNewMessages() {
    var receiverIdEl = document.getElementById('receiver-id');
    var lastMsgIdEl = document.getElementById('last-msg-id');

    if (!receiverIdEl || !lastMsgIdEl) return;

    var receiverId = receiverIdEl.value;
    var lastMsgId = lastMsgIdEl.value;

    fetch('/mesajlar/yeni/' + receiverId + '?after=' + lastMsgId)
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (data.messages && data.messages.length > 0) {
            data.messages.forEach(function (msg) {
                // Check if message already displayed
                if (document.querySelector('[data-msg-id="' + msg.id + '"]')) return;

                var isMine = msg.sender_id == getCurrentUserId();
                appendDirectMessage(
                    msg.content,
                    new Date(msg.created_at).toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit' }),
                    isMine,
                    msg.id
                );
                lastMsgIdEl.value = msg.id;
            });
        }
    })
    .catch(function () {
        // Silent fail on poll
    });
}

function getCurrentUserId() {
    // Extract from page context or a meta tag
    var meta = document.querySelector('meta[name="user-id"]');
    return meta ? meta.content : '0';
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

// Poll for new messages every 5 seconds
document.addEventListener('DOMContentLoaded', function () {
    var area = document.getElementById('message-area');
    if (area) {
        area.scrollTop = area.scrollHeight;
        setInterval(pollNewMessages, 5000);
    }
});
