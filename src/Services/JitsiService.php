<?php

namespace App\Services;

class JitsiService
{
    private string $domain;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/services.php';
        $this->domain = $config['jitsi']['domain'];
    }

    public function getDomain(): string
    {
        return $this->domain;
    }

    public function generateRoomName(int $appointmentId): string
    {
        return 'appointment_' . $appointmentId . '_' . bin2hex(random_bytes(8));
    }

    public function getRoomUrl(string $roomName): string
    {
        return 'https://' . $this->domain . '/' . $roomName;
    }

    public function getEmbedConfig(string $roomName, string $displayName): array
    {
        return [
            'domain' => $this->domain,
            'roomName' => $roomName,
            'userInfo' => [
                'displayName' => $displayName,
            ],
            'configOverwrite' => [
                'startWithAudioMuted' => true,
                'startWithVideoMuted' => false,
                'prejoinPageEnabled' => false,
            ],
            'interfaceConfigOverwrite' => [
                'SHOW_JITSI_WATERMARK' => false,
                'SHOW_WATERMARK_FOR_GUESTS' => false,
                'DEFAULT_BACKGROUND' => '#1e40af',
            ],
        ];
    }
}
