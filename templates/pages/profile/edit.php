<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Profil Duzenle</h1>

    <div class="card">
        <form method="POST" action="/profil">
            <?= \App\Core\View::csrf() ?>

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Ad Soyad</label>
                <input type="text" id="name" name="name" class="input-field" value="<?= \App\Core\View::e($user['name'] ?? '') ?>" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" class="input-field bg-gray-50" value="<?= \App\Core\View::e($user['email'] ?? '') ?>" disabled>
                <p class="text-xs text-gray-400 mt-1">Email degistirilemez.</p>
            </div>

            <?php if (\App\Core\Auth::isStudent()): ?>
                <hr class="my-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ogrenci Bilgileri</h2>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="school_name" class="block text-sm font-medium text-gray-700 mb-1">Okul Adi</label>
                        <input type="text" id="school_name" name="school_name" class="input-field" value="<?= \App\Core\View::e($profile['school_name'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">Sinif</label>
                        <select id="grade" name="grade" class="input-field">
                            <option value="">Secin</option>
                            <?php for ($i = 9; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>" <?= ($profile['grade'] ?? 0) == $i ? 'selected' : '' ?>><?= $i ?>. Sinif</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="target_department" class="block text-sm font-medium text-gray-700 mb-1">Hedef Bolum</label>
                    <input type="text" id="target_department" name="target_department" class="input-field" value="<?= \App\Core\View::e($profile['target_department'] ?? '') ?>" placeholder="Orn: Bilgisayar Muhendisligi">
                </div>

                <div class="mb-4">
                    <label for="strengths" class="block text-sm font-medium text-gray-700 mb-1">Guclu Yonlerim</label>
                    <textarea id="strengths" name="strengths" class="input-field" rows="2" placeholder="Orn: Matematik, Geometri"><?= \App\Core\View::e($profile['strengths'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="weaknesses" class="block text-sm font-medium text-gray-700 mb-1">Gelistirmem Gereken Alanlar</label>
                    <textarea id="weaknesses" name="weaknesses" class="input-field" rows="2" placeholder="Orn: Kimya, Biyoloji"><?= \App\Core\View::e($profile['weaknesses'] ?? '') ?></textarea>
                </div>
            <?php endif; ?>

            <?php if (\App\Core\Auth::isCoach()): ?>
                <hr class="my-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Koc Bilgileri</h2>

                <div class="mb-4">
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">Biyografi</label>
                    <textarea id="bio" name="bio" class="input-field" rows="4" placeholder="Kendinizi tanistin..."><?= \App\Core\View::e($profile['bio'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="expertise" class="block text-sm font-medium text-gray-700 mb-1">Uzmanlik Alanlari</label>
                    <input type="text" id="expertise" name="expertise" class="input-field" value="<?= \App\Core\View::e($profile['expertise'] ?? '') ?>" placeholder="Orn: Matematik, Fizik, TYT, AYT">
                </div>

                <div class="mb-4">
                    <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-1">Saat Ucreti (TL)</label>
                    <input type="number" id="hourly_rate" name="hourly_rate" class="input-field" value="<?= $profile['hourly_rate'] ?? 0 ?>" min="0" step="10">
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-primary w-full mt-2">Kaydet</button>
        </form>
    </div>
</div>
