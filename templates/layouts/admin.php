<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= \App\Core\View::e($title ?? 'Kocluk Platformu') ?></title>
    <link href="/css/output.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-gray-900 text-white px-6 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="/admin" class="text-xl font-bold">Admin Panel</a>
        </div>
        <div class="flex items-center space-x-4">
            <a href="/panel" class="text-gray-300 hover:text-white text-sm">Siteye Don</a>
            <span class="text-gray-400 text-sm"><?= \App\Core\View::e(\App\Core\Auth::name() ?? '') ?></span>
            <a href="/cikis" class="text-red-400 hover:text-red-300 text-sm">Cikis</a>
        </div>
    </nav>

    <div class="flex">
        <aside class="w-64 bg-gray-800 min-h-screen p-4">
            <nav class="space-y-2">
                <a href="/admin" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">Dashboard</a>
                <a href="/admin/kullanicilar" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">Kullanicilar</a>
                <a href="/admin/koclar" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">Koclar</a>
            </nav>
        </aside>

        <main class="flex-1 p-6 lg:p-8">
            <?php if ($successMsg = \App\Core\View::success()): ?>
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    <?= \App\Core\View::e($successMsg) ?>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg = \App\Core\Session::getFlash('error')): ?>
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    <?= \App\Core\View::e($errorMsg) ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
</body>
</html>
