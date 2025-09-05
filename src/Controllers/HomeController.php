<?php

namespace App\Controllers;

use Symfony\Component\HttpFoundation\Request;

class HomeController extends BaseController
{
    public function index(Request $request)
    {
        return $this->render('home/index');
    }

    public function pricing(Request $request)
    {
        $plans = [
            [
                'name' => 'Free',
                'price' => 0,
                'interval' => 'forever',
                'features' => [
                    'Basic dashboard access',
                    'Limited storage',
                    'Community support',
                    'Up to 3 projects'
                ],
                'popular' => false,
                'stripe_price_id' => null
            ],
            [
                'name' => 'Pro',
                'price' => 9.99,
                'interval' => 'month',
                'features' => [
                    'Full dashboard access',
                    'Unlimited storage',
                    'Priority support',
                    'Unlimited projects',
                    'Advanced analytics',
                    'API access'
                ],
                'popular' => true,
                'stripe_price_id' => 'price_pro_monthly'
            ],
            [
                'name' => 'Enterprise',
                'price' => 29.99,
                'interval' => 'month',
                'features' => [
                    'Everything in Pro',
                    'White-label options',
                    'Dedicated support',
                    'Custom integrations',
                    'SLA guarantee',
                    'Advanced security'
                ],
                'popular' => false,
                'stripe_price_id' => 'price_enterprise_monthly'
            ]
        ];

        return $this->render('home/pricing', ['plans' => $plans]);
    }
}
