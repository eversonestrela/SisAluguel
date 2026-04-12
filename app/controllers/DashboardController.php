<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Services\DashboardService;

class DashboardController extends Controller
{
    private DashboardService $service;

    public function __construct()
    {
        $this->service = new DashboardService();
    }

    public function index(array $params): void
    {
        Auth::requireAuth();

        $user = Auth::user();
        switch ($user['role']) {
            case 'admin':
                $stats = $this->service->getAdminStats();
                break;
            case 'owner':
                $stats = $this->service->getOwnerStats(Auth::id());
                break;
            case 'tenant':
                $stats = $this->service->getTenantStats(Auth::id());
                break;
            default:
                $stats = [];
        }

        $this->render('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'stats'     => $stats,
        ]);
    }
}
