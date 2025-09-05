<?php

namespace App\Controllers;

use App\Utils\Auth;
use Symfony\Component\HttpFoundation\Request;

class DashboardController extends BaseController
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Redirect based on user role
        switch ($user['role']) {
            case ROLE_ADMIN:
                return $this->redirect('/admin');
            case ROLE_USER:
            case ROLE_FREE:
            default:
                return $this->render('dashboard/index', ['user' => $user]);
        }
    }

    public function premium(Request $request)
    {
        $user = Auth::user();

        // Check if user has premium access
        if (!Auth::isSubscribed() && !Auth::isAdmin()) {
            $this->flash('error', 'You need a premium subscription to access this content');
            return $this->redirect('/pricing');
        }

        return $this->render('dashboard/premium', [
            'user' => $user,
            'premium_content' => $this->getPremiumContent()
        ]);
    }

    private function getPremiumContent(): array
    {
        return [
            [
                'title' => 'Advanced Analytics Dashboard',
                'description' => 'Get detailed insights into your usage patterns and performance metrics.',
                'features' => ['Real-time data', 'Custom reports', 'Export capabilities']
            ],
            [
                'title' => 'API Access',
                'description' => 'Integrate our platform with your existing tools and workflows.',
                'features' => ['RESTful API', 'Webhook support', 'OAuth authentication']
            ],
            [
                'title' => 'Priority Support',
                'description' => 'Get help when you need it with our dedicated support team.',
                'features' => ['24/7 support', 'Phone support', 'Dedicated account manager']
            ],
            [
                'title' => 'White-label Solutions',
                'description' => 'Customize the platform to match your brand and requirements.',
                'features' => ['Custom branding', 'Domain configuration', 'Advanced customization']
            ]
        ];
    }
}
