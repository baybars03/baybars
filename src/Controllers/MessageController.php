<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\Message;
use App\Models\User;

class MessageController
{
    public function index(): void
    {
        $userId = Auth::id();
        $conversations = Message::getConversationList($userId);

        View::render('pages/messages/inbox', [
            'conversations' => $conversations,
            'active_conversation' => null,
            'messages' => [],
        ]);
    }

    public function conversation(string $id): void
    {
        $userId = Auth::id();
        $otherUserId = (int) $id;

        $otherUser = User::find($otherUserId);
        if (!$otherUser) {
            http_response_code(404);
            View::render('pages/errors/404');
            return;
        }

        // Mark messages as read
        Message::markAsRead($otherUserId, $userId);

        $conversations = Message::getConversationList($userId);
        $messages = Message::getConversation($userId, $otherUserId);

        View::render('pages/messages/inbox', [
            'conversations' => $conversations,
            'active_conversation' => $otherUser,
            'messages' => $messages,
        ]);
    }

    public function send(): void
    {
        header('Content-Type: application/json');

        $userId = Auth::id();
        $receiverId = (int) ($_POST['receiver_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');

        if (!$receiverId || empty($content)) {
            echo json_encode(['error' => 'Mesaj bos olamaz.']);
            return;
        }

        $messageId = Message::send($userId, $receiverId, $content);

        echo json_encode([
            'success' => true,
            'message_id' => $messageId,
            'sender_name' => Auth::name(),
            'content' => htmlspecialchars($content, ENT_QUOTES, 'UTF-8'),
            'created_at' => date('H:i'),
        ]);
    }

    public function fetchNew(string $id): void
    {
        header('Content-Type: application/json');

        $userId = Auth::id();
        $otherUserId = (int) $id;
        $afterId = (int) ($_GET['after'] ?? 0);

        $messages = Message::getNewMessages($userId, $otherUserId, $afterId);

        // Mark as read
        Message::markAsRead($otherUserId, $userId);

        echo json_encode([
            'messages' => $messages,
        ]);
    }
}
