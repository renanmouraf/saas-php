<?php

namespace App\Controllers;

use App\Models\User;
use App\Utils\ActivityLogger;
use Symfony\Component\HttpFoundation\Request;

class AdminController extends BaseController
{
    public function dashboard(Request $request)
    {
        $userModel = new User();

        $stats = [
            'total_users' => $userModel->count(),
            'admin_users' => $userModel->count(['role' => ROLE_ADMIN]),
            'premium_users' => $userModel->count(['role' => ROLE_USER]),
            'free_users' => $userModel->count(['role' => ROLE_FREE]),
            'subscribed_users' => $userModel->count(['subscription_status' => 'active'])
        ];

        $recentActivity = ActivityLogger::getRecentActivity(10);

        return $this->render('admin/dashboard', [
            'stats' => $stats,
            'recent_activity' => $recentActivity
        ]);
    }

    public function users(Request $request)
    {
        $userModel = new User();
        $page = (int) ($request->query->get('page') ?: 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $users = $userModel->findAll([], 'created_at DESC', $limit, $offset);
        $totalUsers = $userModel->count();
        $totalPages = ceil($totalUsers / $limit);

        return $this->render('admin/users', [
            'users' => $users,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_users' => $totalUsers
        ]);
    }
}
