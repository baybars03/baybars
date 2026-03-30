<?php

namespace App\Models;

use App\Core\Database;

class Message
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function send(int $senderId, int $receiverId, string $content): int
    {
        return self::db()->insert('messages', [
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'content' => $content,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function getConversation(int $userId, int $otherUserId): array
    {
        return self::db()->fetchAll(
            'SELECT m.*, u.name as sender_name
             FROM messages m
             JOIN users u ON m.sender_id = u.id
             WHERE (m.sender_id = ? AND m.receiver_id = ?)
                OR (m.sender_id = ? AND m.receiver_id = ?)
             ORDER BY m.created_at ASC',
            [$userId, $otherUserId, $otherUserId, $userId]
        );
    }

    public static function getConversationList(int $userId): array
    {
        return self::db()->fetchAll(
            "SELECT u.id, u.name, u.avatar, u.role,
                    m.content as last_message, m.created_at as last_message_at,
                    (SELECT COUNT(*) FROM messages WHERE sender_id = u.id AND receiver_id = ? AND is_read = 0) as unread_count
             FROM users u
             INNER JOIN (
                 SELECT 
                     CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as other_user_id,
                     MAX(id) as last_msg_id
                 FROM messages
                 WHERE sender_id = ? OR receiver_id = ?
                 GROUP BY other_user_id
             ) latest ON u.id = latest.other_user_id
             INNER JOIN messages m ON m.id = latest.last_msg_id
             ORDER BY m.created_at DESC",
            [$userId, $userId, $userId, $userId]
        );
    }

    public static function markAsRead(int $senderId, int $receiverId): void
    {
        self::db()->update(
            'messages',
            ['is_read' => 1],
            'sender_id = ? AND receiver_id = ? AND is_read = 0',
            [$senderId, $receiverId]
        );
    }

    public static function getNewMessages(int $userId, int $otherUserId, int $afterId): array
    {
        return self::db()->fetchAll(
            'SELECT m.*, u.name as sender_name
             FROM messages m
             JOIN users u ON m.sender_id = u.id
             WHERE ((m.sender_id = ? AND m.receiver_id = ?)
                OR (m.sender_id = ? AND m.receiver_id = ?))
                AND m.id > ?
             ORDER BY m.created_at ASC',
            [$userId, $otherUserId, $otherUserId, $userId, $afterId]
        );
    }

    public static function getUnreadCount(int $userId): int
    {
        $result = self::db()->fetch(
            'SELECT COUNT(*) as total FROM messages WHERE receiver_id = ? AND is_read = 0',
            [$userId]
        );
        return (int) ($result['total'] ?? 0);
    }
}
