<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\TenantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantController extends Controller
{
    protected $tenantService;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    public function index()
    {
        $tenants = $this->tenantService->getAllTenants();
        $recentVerifications = $this->tenantService->getRecentVerifications();
        return view('tenants.index', compact('tenants', 'recentVerifications'));
    }

    public function show($locale, $id)
    {
        $tenant = $this->tenantService->getTenantDetails($id);
        return view('tenants.show', compact('tenant'));
    }

    public function approve($locale, $id)
    {
        $this->tenantService->approveTenant($id, Auth::id());
        return redirect()->back()->with('success', __('dashboard.tenants.flash_approved'));
    }

    public function reject($locale, $id)
    {
        $this->tenantService->rejectTenant($id, Auth::id());
        return redirect()->back()->with('success', __('dashboard.tenants.flash_rejected'));
    }
}
