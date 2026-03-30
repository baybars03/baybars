<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Kullanici Yonetimi</h1>

    <div class="card overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">ID</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Ad</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Email</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Rol</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Durum</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Kayit</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-3 px-4"><?= $u['id'] ?></td>
                        <td class="py-3 px-4 font-medium"><?= \App\Core\View::e($u['name']) ?></td>
                        <td class="py-3 px-4"><?= \App\Core\View::e($u['email']) ?></td>
                        <td class="py-3 px-4">
                            <?php
                            $roleBadges = ['ogrenci' => 'info', 'koc' => 'success', 'admin' => 'danger'];
                            $roleBadge = $roleBadges[$u['role']] ?? 'info';
                            ?>
                            <span class="badge-<?= $roleBadge ?>"><?= ucfirst($u['role']) ?></span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="badge-<?= $u['is_active'] ? 'success' : 'danger' ?>">
                                <?= $u['is_active'] ? 'Aktif' : 'Pasif' ?>
                            </span>
                        </td>
                        <td class="py-3 px-4 text-gray-500"><?= \App\Core\View::formatDate($u['created_at'], 'd.m.Y') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
