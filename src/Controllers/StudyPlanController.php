<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\StudentProfile;
use App\Models\StudyPlan;
use App\Services\GroqService;

class StudyPlanController
{
    public function index(): void
    {
        $userId = Auth::id();
        $plans = StudyPlan::getStudentPlans($userId);

        View::render('pages/ai-coach/study-plan', [
            'plans' => $plans,
        ]);
    }

    public function create(): void
    {
        View::render('pages/ai-coach/study-plan-create');
    }

    public function store(): void
    {
        if (!Session::verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
            Session::flash('error', 'Gecersiz istek.');
            header('Location: /ders-plani/olustur');
            exit;
        }

        $userId = Auth::id();

        // Check plan limit for free users
        $config = require __DIR__ . '/../../config/app.php';
        if (!Auth::isPremium()) {
            $planCount = StudyPlan::countStudentPlans($userId);
            if ($planCount >= $config['free_max_study_plans']) {
                Session::flash('error', 'Ucretsiz plan limitinize ulastiniz. Premium\'a gecis yapin.');
                header('Location: /ders-plani');
                exit;
            }
        }

        $title = trim($_POST['title'] ?? '');
        $startDate = $_POST['start_date'] ?? date('Y-m-d');
        $endDate = $_POST['end_date'] ?? date('Y-m-d', strtotime('+7 days'));

        if (empty($title)) {
            Session::flash('error', 'Plan basligi zorunludur.');
            header('Location: /ders-plani/olustur');
            exit;
        }

        $planId = StudyPlan::create([
            'student_id' => $userId,
            'title' => $title,
            'plan_data' => [],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'ai_generated' => 0,
        ]);

        // Add tasks
        if (isset($_POST['tasks']) && is_array($_POST['tasks'])) {
            foreach ($_POST['tasks'] as $i => $task) {
                if (!empty($task['title'])) {
                    StudyPlan::addTask($planId, [
                        'title' => $task['title'],
                        'description' => $task['description'] ?? '',
                        'due_date' => $task['due_date'] ?? null,
                        'sort_order' => $i,
                    ]);
                }
            }
        }

        Session::flash('success', 'Ders plani olusturuldu.');
        header('Location: /ders-plani/' . $planId);
        exit;
    }

    public function aiGenerate(): void
    {
        header('Content-Type: application/json');

        $userId = Auth::id();

        // Check plan limit for free users
        $config = require __DIR__ . '/../../config/app.php';
        if (!Auth::isPremium()) {
            $planCount = StudyPlan::countStudentPlans($userId);
            if ($planCount >= $config['free_max_study_plans']) {
                echo json_encode(['error' => 'Ucretsiz plan limitinize ulastiniz.']);
                return;
            }
        }

        $profile = StudentProfile::getWithUser($userId);

        $groq = new GroqService();
        $response = $groq->generateStudyPlan([
            'grade' => $profile['grade'] ?? '',
            'target_department' => $profile['target_department'] ?? '',
            'strengths' => $profile['strengths'] ?? '',
            'weaknesses' => $profile['weaknesses'] ?? '',
        ]);

        if (!$response) {
            echo json_encode(['error' => 'AI plan olusturamadi. Tekrar deneyin.']);
            return;
        }

        // Try to parse JSON from response
        $planData = [];
        if (preg_match('/\{.*\}/s', $response, $matches)) {
            $parsed = json_decode($matches[0], true);
            if ($parsed && isset($parsed['tasks'])) {
                $planData = $parsed;
            }
        }

        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+7 days'));

        $planId = StudyPlan::create([
            'student_id' => $userId,
            'title' => 'AI Onerisi - ' . date('d.m.Y'),
            'plan_data' => $planData,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'ai_generated' => 1,
        ]);

        // Add tasks from AI response
        if (!empty($planData['tasks'])) {
            foreach ($planData['tasks'] as $i => $task) {
                $dueDate = isset($task['day'])
                    ? date('Y-m-d', strtotime("+{$task['day']} days"))
                    : null;

                StudyPlan::addTask($planId, [
                    'title' => $task['title'] ?? 'Gorev ' . ($i + 1),
                    'description' => $task['description'] ?? '',
                    'due_date' => $dueDate,
                    'sort_order' => $i,
                ]);
            }
        }

        echo json_encode([
            'success' => true,
            'plan_id' => $planId,
            'redirect' => '/ders-plani/' . $planId,
        ]);
    }

    public function show(string $id): void
    {
        $plan = StudyPlan::getWithTasks((int) $id);

        if (!$plan || $plan['student_id'] !== Auth::id()) {
            http_response_code(404);
            View::render('pages/errors/404');
            return;
        }

        View::render('pages/ai-coach/study-plan-detail', [
            'plan' => $plan,
        ]);
    }

    public function toggleTask(): void
    {
        header('Content-Type: application/json');

        $taskId = (int) ($_POST['task_id'] ?? 0);
        if (!$taskId) {
            echo json_encode(['error' => 'Gecersiz gorev.']);
            return;
        }

        StudyPlan::toggleTask($taskId);
        echo json_encode(['success' => true]);
    }
}
