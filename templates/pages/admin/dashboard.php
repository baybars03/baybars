<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Admin Dashboard</h1>

    <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="card text-center">
            <p class="text-3xl font-bold text-primary-600"><?= $stats['total_users'] ?? 0 ?></p>
            <p class="text-sm text-gray-500">Toplam Kullanici</p>
        </div>
        <div class="card text-center">
            <p class="text-3xl font-bold text-accent-600"><?= $stats['total_students'] ?? 0 ?></p>
            <p class="text-sm text-gray-500">Ogrenci</p>
        </div>
        <div class="card text-center">
            <p class="text-3xl font-bold text-purple-600"><?= $stats['total_coaches'] ?? 0 ?></p>
            <p class="text-sm text-gray-500">Koc</p>
        </div>
        <div class="card text-center">
            <p class="text-3xl font-bold text-yellow-600"><?= $stats['pending_coaches'] ?? 0 ?></p>
            <p class="text-sm text-gray-500">Bekleyen Koc</p>
        </div>
        <div class="card text-center">
            <p class="text-3xl font-bold text-blue-600"><?= $stats['pending_appointments'] ?? 0 ?></p>
            <p class="text-sm text-gray-500">Bekleyen Randevu</p>
        </div>
        <div class="card text-center">
            <p class="text-3xl font-bold text-green-600"><?= number_format($stats['total_revenue'] ?? 0) ?> TL</p>
            <p class="text-sm text-gray-500">Toplam Gelir</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="card">
            <h2 class="text-lg font-semibold mb-4">Hizli Erisim</h2>
            <div class="space-y-2">
                <a href="/admin/kullanicilar" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">Kullanici Yonetimi</a>
                <a href="/admin/koclar" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">Koc Onaylama</a>
            </div>
        </div>
    </div>
</div>
