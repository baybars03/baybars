<div class="max-w-5xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Mesajlar</h1>

    <div class="card p-0 flex" style="height: 550px;">
        <!-- Conversation List -->
        <div class="w-80 border-r border-gray-100 overflow-y-auto flex-shrink-0">
            <?php if (empty($conversations)): ?>
                <div class="p-6 text-center text-gray-500 text-sm">
                    Henuz mesajiniz bulunmuyor.
                </div>
            <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                    <a href="/mesajlar/<?= $conv['id'] ?>"
                       class="block px-4 py-3 border-b border-gray-50 hover:bg-gray-50 transition-colors
                              <?= ($active_conversation && $active_conversation['id'] == $conv['id']) ? 'bg-primary-50' : '' ?>">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-medium flex-shrink-0">
                                <?= strtoupper(substr($conv['name'] ?? 'U', 0, 1)) ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="font-medium text-gray-900 text-sm truncate"><?= \App\Core\View::e($conv['name'] ?? '') ?></p>
                                    <?php if ($conv['unread_count'] > 0): ?>
                                        <span class="bg-primary-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?= $conv['unread_count'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-xs text-gray-500 truncate"><?= \App\Core\View::e($conv['last_message'] ?? '') ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Chat Area -->
        <div class="flex-1 flex flex-col">
            <?php if ($active_conversation): ?>
                <!-- Header -->
                <div class="px-6 py-3 border-b border-gray-100 flex items-center space-x-3">
                    <div class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-medium text-sm">
                        <?= strtoupper(substr($active_conversation['name'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 text-sm"><?= \App\Core\View::e($active_conversation['name'] ?? '') ?></p>
                        <p class="text-xs text-gray-500"><?= \App\Core\View::e(ucfirst($active_conversation['role'] ?? '')) ?></p>
                    </div>
                </div>

                <!-- Messages -->
                <div id="message-area" class="flex-1 overflow-y-auto p-4 space-y-3">
                    <?php $lastMsgId = 0; foreach ($messages as $msg): ?>
                        <?php $lastMsgId = max($lastMsgId, $msg['id']); ?>
                        <div class="flex <?= $msg['sender_id'] == \App\Core\Auth::id() ? 'justify-end' : 'justify-start' ?>">
                            <div class="max-w-[70%] <?= $msg['sender_id'] == \App\Core\Auth::id() ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-800' ?> rounded-2xl px-4 py-2">
                                <p class="text-sm"><?= \App\Core\View::e($msg['content']) ?></p>
                                <span class="text-xs <?= $msg['sender_id'] == \App\Core\Auth::id() ? 'text-primary-200' : 'text-gray-400' ?> mt-0.5 block">
                                    <?= \App\Core\View::formatDate($msg['created_at'], 'H:i') ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Input -->
                <div class="border-t border-gray-100 p-3">
                    <form id="msg-form" onsubmit="sendDirectMessage(event)" class="flex space-x-2">
                        <input type="hidden" id="receiver-id" value="<?= $active_conversation['id'] ?>">
                        <input type="hidden" id="last-msg-id" value="<?= $lastMsgId ?>">
                        <input type="text" id="msg-input" class="input-field flex-1" placeholder="Mesajinizi yazin..." autocomplete="off">
                        <button type="submit" class="btn-primary px-4">Gonder</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="flex-1 flex items-center justify-center text-gray-400">
                    <p>Bir sohbet secin</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="/js/messaging.js"></script>
