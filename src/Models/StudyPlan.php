<?php

namespace App\Models;

use App\Core\Database;

class StudyPlan
{
    private static function db(): Database
    {
        return Database::getInstance();
    }

    public static function find(int $id): ?array
    {
        return self::db()->fetch('SELECT * FROM study_plans WHERE id = ?', [$id]);
    }

    public static function create(array $data): int
    {
        return self::db()->insert('study_plans', [
            'student_id' => $data['student_id'],
            'title' => $data['title'],
            'plan_data' => json_encode($data['plan_data'] ?? [], JSON_UNESCAPED_UNICODE),
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'ai_generated' => $data['ai_generated'] ?? 0,
        ]);
    }

    public static function getStudentPlans(int $studentId): array
    {
        return self::db()->fetchAll(
            'SELECT sp.*, 
                    (SELECT COUNT(*) FROM study_plan_tasks WHERE plan_id = sp.id) as total_tasks,
                    (SELECT COUNT(*) FROM study_plan_tasks WHERE plan_id = sp.id AND is_completed = 1) as completed_tasks
             FROM study_plans sp
             WHERE sp.student_id = ?
             ORDER BY sp.created_at DESC',
            [$studentId]
        );
    }

    public static function getWithTasks(int $id): ?array
    {
        $plan = self::find($id);
        if (!$plan) {
            return null;
        }

        $plan['tasks'] = self::db()->fetchAll(
            'SELECT * FROM study_plan_tasks WHERE plan_id = ? ORDER BY sort_order ASC, due_date ASC',
            [$id]
        );

        return $plan;
    }

    public static function addTask(int $planId, array $data): int
    {
        return self::db()->insert('study_plan_tasks', [
            'plan_id' => $planId,
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'due_date' => $data['due_date'] ?? null,
            'is_completed' => 0,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
    }

    public static function toggleTask(int $taskId): void
    {
        $task = self::db()->fetch('SELECT is_completed FROM study_plan_tasks WHERE id = ?', [$taskId]);
        if ($task) {
            self::db()->update(
                'study_plan_tasks',
                ['is_completed' => $task['is_completed'] ? 0 : 1],
                'id = ?',
                [$taskId]
            );
        }
    }

    public static function countStudentPlans(int $studentId): int
    {
        $result = self::db()->fetch(
            'SELECT COUNT(*) as total FROM study_plans WHERE student_id = ?',
            [$studentId]
        );
        return (int) ($result['total'] ?? 0);
    }
}
