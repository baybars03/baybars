<?php

namespace App\Models;

use App\Core\Database;

class AIConversation
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function find(int $id): ?array
    {
        return self::db()->fetch('SELECT * FROM ai_conversations WHERE id = ?', [$id]);
    }

    public static function create(int $studentId, string $sessionType = 'general'): int
    {
        return self::db()->insert('ai_conversations', [
            'student_id' => $studentId,
            'session_type' => $sessionType,
            'messages' => json_encode([]),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function getMessages(int $id): array
    {
        $conv = self::find($id);
        if (!$conv) {
            return [];
        }
        return json_decode($conv['messages'], true) ?: [];
    }

    public static function addMessage(int $id, string $role, string $content): void
    {
        $messages = self::getMessages($id);
        $messages[] = [
            'role' => $role,
            'content' => $content,
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        self::db()->update('ai_conversations', [
            'messages' => json_encode($messages, JSON_UNESCAPED_UNICODE),
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$id]);
    }

    public static function getStudentConversations(int $studentId): array
    {
        return self::db()->fetchAll(
            'SELECT * FROM ai_conversations WHERE student_id = ? ORDER BY updated_at DESC',
            [$studentId]
        );
    }

    public static function getActiveConversation(int $studentId): ?array
    {
        return self::db()->fetch(
            'SELECT * FROM ai_conversations WHERE student_id = ? ORDER BY updated_at DESC LIMIT 1',
            [$studentId]
        );
    }

    public static function countTodayMessages(int $studentId): int
    {
        $result = self::db()->fetch(
            "SELECT COUNT(*) as total FROM ai_conversations ac
             WHERE ac.student_id = ? AND DATE(ac.updated_at) = CURDATE()",
            [$studentId]
        );

        // Count individual user messages across all today's conversations
        $conversations = self::db()->fetchAll(
            "SELECT messages FROM ai_conversations WHERE student_id = ? AND DATE(updated_at) = CURDATE()",
            [$studentId]
        );

        $count = 0;
        foreach ($conversations as $conv) {
            $messages = json_decode($conv['messages'], true) ?: [];
            foreach ($messages as $msg) {
                if ($msg['role'] === 'user') {
                    $count++;
                }
            }
        }

        return $count;
    }
}
