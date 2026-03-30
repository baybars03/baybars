<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #2563eb;">Randevu Hatirlatmasi</h1>
        <p>Yaklasan bir randevunuz bulunmaktadir:</p>
        <div style="background: #f3f4f6; padding: 16px; border-radius: 8px; margin: 16px 0;">
            <p><strong>Tarih:</strong> <?= htmlspecialchars($appointment['scheduled_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Sure:</strong> <?= $appointment['duration_minutes'] ?? 60 ?> dakika</p>
        </div>
        <p>
            <a href="<?= $_ENV['APP_URL'] ?? 'http://localhost:8000' ?>/randevular"
               style="display: inline-block; background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px;">
                Randevuyu Goruntule
            </a>
        </p>
    </div>
</body>
</html>
