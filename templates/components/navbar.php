<nav class="bg-white shadow-sm border-b border-gray-100 px-6 py-3 flex items-center justify-between fixed top-0 left-0 right-0 z-50">
    <div class="flex items-center space-x-4">
        <button id="sidebar-toggle" class="lg:hidden text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <a href="/panel" class="text-xl font-bold text-primary-600">Kocluk Platformu</a>
    </div>

    <div class="flex items-center space-x-4">
        <?php if (\App\Core\Auth::check()): ?>
            <?php $unreadCount = \App\Models\Message::getUnreadCount(\App\Core\Auth::id()); ?>
            <a href="/mesajlar" class="relative text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                <?php if ($unreadCount > 0): ?>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>

            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-medium text-sm">
                    <?= strtoupper(substr(\App\Core\Auth::name() ?? 'U', 0, 1)) ?>
                </div>
                <span class="text-sm font-medium text-gray-700 hidden md:inline"><?= \App\Core\View::e(\App\Core\Auth::name() ?? '') ?></span>
            </div>

            <a href="/cikis" class="text-gray-400 hover:text-red-500 text-sm">Cikis</a>
        <?php else: ?>
            <a href="/giris" class="text-sm text-gray-600 hover:text-primary-600">Giris Yap</a>
            <a href="/kayit" class="btn-primary text-sm">Kayit Ol</a>
        <?php endif; ?>
    </div>
</nav>
<div class="h-14"></div>
