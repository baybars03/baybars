<?php

namespace App\Services;

class EmailService
{
    private array $config;

    public function __construct()
    {
        $services = require __DIR__ . '/../../config/services.php';
        $this->config = $services['smtp'];
    }

    public function send(string $to, string $subject, string $body): bool
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $this->config['from_name'] . ' <' . $this->config['from_email'] . '>',
            'Reply-To: ' . $this->config['from_email'],
        ];

        return mail($to, $subject, $body, implode("\r\n", $headers));
    }

    public function sendWelcome(string $to, string $name): bool
    {
        $subject = 'Kocluk Platformuna Hosgeldiniz!';
        $body = $this->renderTemplate('emails/welcome', [
            'name' => $name,
        ]);
        return $this->send($to, $subject, $body);
    }

    public function sendAppointmentReminder(string $to, array $appointment): bool
    {
        $subject = 'Randevu Hatirlatmasi';
        $body = $this->renderTemplate('emails/appointment-reminder', [
            'appointment' => $appointment,
        ]);
        return $this->send($to, $subject, $body);
    }

    private function renderTemplate(string $template, array $data): string
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../../templates/' . $template . '.php';
        return ob_get_clean();
    }
}
