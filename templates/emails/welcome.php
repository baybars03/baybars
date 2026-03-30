<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #2563eb;">Hosgeldiniz!</h1>
        <p>Merhaba <?= htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8') ?>,</p>
        <p>Kocluk Platformumuza hosgeldiniz! YKS hazirlignizda size yardimci olmak icin sabrsizlaniyoruz.</p>
        <p>Platformda yapabilecekleriniz:</p>
        <ul>
            <li>AI Koc ile 7/24 sohbet edin</li>
            <li>Kisisellestirilmis ders plani olusturun</li>
            <li>Uzman koclarla birebir gorusun</li>
        </ul>
        <p>
            <a href="<?= $_ENV['APP_URL'] ?? 'http://localhost:8000' ?>/panel"
               style="display: inline-block; background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px;">
                Panele Git
            </a>
        </p>
        <p style="color: #666; font-size: 14px;">Basarilar dileriz!<br>Kocluk Platformu Ekibi</p>
    </div>
</body>
</html>
