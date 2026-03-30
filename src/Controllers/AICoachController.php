<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\AIConversation;
use App\Models\StudentProfile;
use App\Services\GroqService;

class AICoachController
{
    public function index(): void
    {
        $userId = Auth::id();
        $conversation = AIConversation::getActiveConversation($userId);
        $conversations = AIConversation::getStudentConversations($userId);

        $messages = [];
        if ($conversation) {
            $messages = AIConversation::getMessages($conversation['id']);
        }

        $config = require __DIR__ . '/../../config/app.php';
        $todayCount = AIConversation::countTodayMessages($userId);
        $isPremium = Auth::isPremium();
        $dailyLimit = $config['free_daily_ai_messages'];
        $remainingMessages = $isPremium ? PHP_INT_MAX : max(0, $dailyLimit - $todayCount);

        View::render('pages/ai-coach/chat', [
            'conversation' => $conversation,
            'conversations' => $conversations,
            'messages' => $messages,
            'remaining_messages' => $remainingMessages,
            'is_premium' => $isPremium,
            'daily_limit' => $dailyLimit,
        ]);
    }

    public function sendMessage(): void
    {
        header('Content-Type: application/json');

        $userId = Auth::id();
        $message = trim($_POST['message'] ?? '');

        if (empty($message)) {
            echo json_encode(['error' => 'Mesaj bos olamaz.']);
            return;
        }

        // Check daily limit
        $config = require __DIR__ . '/../../config/app.php';
        $todayCount = AIConversation::countTodayMessages($userId);
        $isPremium = Auth::isPremium();

        if (!$isPremium && $todayCount >= $config['free_daily_ai_messages']) {
            echo json_encode([
                'error' => 'Gunluk ucretsiz mesaj limitinize ulastiniz. Premium\'a gecis yapin.',
                'limit_reached' => true,
            ]);
            return;
        }

        // Get or create conversation
        $conversationId = (int) ($_POST['conversation_id'] ?? 0);
        if (!$conversationId) {
            $conversationId = AIConversation::create($userId, 'general');
        }

        // Add user message
        AIConversation::addMessage($conversationId, 'user', $message);

        // Build context with student profile
        $profile = StudentProfile::getWithUser($userId);
        $contextMessages = AIConversation::getMessages($conversationId);

        // Prepare messages for Groq API
        $apiMessages = [];

        if ($profile) {
            $apiMessages[] = [
                'role' => 'system',
                'content' => sprintf(
                    "Ogrenci bilgileri - Ad: %s, Sinif: %s, Hedef Bolum: %s, Guclu Yonleri: %s, Zayif Yonleri: %s",
                    $profile['name'] ?? '',
                    $profile['grade'] ?? '',
                    $profile['target_department'] ?? '',
                    $profile['strengths'] ?? '',
                    $profile['weaknesses'] ?? ''
                ),
            ];
        }

        foreach ($contextMessages as $msg) {
            $apiMessages[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'assistant',
                'content' => $msg['content'],
            ];
        }

        // Call Groq API
        $groq = new GroqService();
        $response = $groq->chat($apiMessages);

        if ($response) {
            AIConversation::addMessage($conversationId, 'assistant', $response);
            echo json_encode([
                'success' => true,
                'response' => $response,
                'conversation_id' => $conversationId,
            ]);
        } else {
            echo json_encode([
                'error' => 'AI yanit veremedi. Lutfen tekrar deneyin.',
            ]);
        }
    }

    public function newConversation(): void
    {
        $userId = Auth::id();
        $conversationId = AIConversation::create($userId, 'general');

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'conversation_id' => $conversationId,
        ]);
    }

    public function history(): void
    {
        $userId = Auth::id();
        $conversations = AIConversation::getStudentConversations($userId);

        View::render('pages/ai-coach/history', [
            'conversations' => $conversations,
        ]);
    }
}
