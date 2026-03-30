<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">AI Koc</h1>
        <div class="flex items-center space-x-3">
            <?php if (!$is_premium): ?>
                <span class="text-sm text-gray-500">Kalan mesaj: <strong><?= $remaining_messages ?>/<?= $daily_limit ?></strong></span>
            <?php else: ?>
                <span class="badge-success">Premium</span>
            <?php endif; ?>
            <button onclick="startNewConversation()" class="btn-secondary text-sm">Yeni Sohbet</button>
        </div>
    </div>

    <div class="grid lg:grid-cols-4 gap-6">
        <!-- Conversation List -->
        <div class="lg:col-span-1">
            <div class="card p-3">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 px-2">Sohbetler</h3>
                <div class="space-y-1 max-h-96 overflow-y-auto">
                    <?php foreach ($conversations as $conv): ?>
                        <a href="/ai-koc?id=<?= $conv['id'] ?>"
                           class="block px-3 py-2 rounded-lg text-sm <?= ($conversation && $conversation['id'] == $conv['id']) ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' ?>">
                            <?= \App\Core\View::e($conv['session_type'] === 'general' ? 'Genel Sohbet' : $conv['session_type']) ?>
                            <span class="block text-xs text-gray-400"><?= \App\Core\View::formatDate($conv['updated_at']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="lg:col-span-3">
            <div class="card p-0 flex flex-col" style="height: 600px;">
                <!-- Messages -->
                <div id="chat-messages" class="flex-1 overflow-y-auto p-6 space-y-4">
                    <?php if (empty($messages)): ?>
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">AI Kocunuz hazir!</h3>
                            <p class="text-gray-500">YKS hazirlik, ders calisma, motivasyon... Herhangi bir konuda soru sorun.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="flex <?= $msg['role'] === 'user' ? 'justify-end' : 'justify-start' ?>">
                                <div class="max-w-[80%] <?= $msg['role'] === 'user' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-800' ?> rounded-2xl px-4 py-3">
                                    <p class="text-sm whitespace-pre-wrap"><?= \App\Core\View::e($msg['content']) ?></p>
                                    <span class="text-xs <?= $msg['role'] === 'user' ? 'text-primary-200' : 'text-gray-400' ?> mt-1 block">
                                        <?= isset($msg['timestamp']) ? \App\Core\View::formatDate($msg['timestamp'], 'H:i') : '' ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Input -->
                <div class="border-t border-gray-100 p-4">
                    <form id="chat-form" onsubmit="sendMessage(event)" class="flex space-x-3">
                        <input type="hidden" id="conversation-id" value="<?= $conversation['id'] ?? '' ?>">
                        <input type="text" id="chat-input" class="input-field flex-1" placeholder="Mesajinizi yazin..." autocomplete="off">
                        <button type="submit" id="send-btn" class="btn-primary">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="/js/chat.js"></script>
