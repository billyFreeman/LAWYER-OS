<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LegalAuditLog;
use Illuminate\Http\Request;

class LegalAuditController extends Controller
{
    public function index(Request $request)
    {
        $query = LegalAuditLog::with('user')->latest();

        if ($search = $request->get('search')) {
            $query->where('action', 'like', "%{$search}%")
                  ->orWhere('metadata', 'like', "%{$search}%");
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('audit.index', compact('logs'));
    }

    public function show($locale, LegalAuditLog $log)
    {
        return view('audit.show', compact('log'));
    }
}
