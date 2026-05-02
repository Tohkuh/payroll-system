<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\PayrollRun;

class DashboardController extends Controller {
    public function index() {
        return view('dashboard.index', [
            'total_employees'    => Employee::where('status', '=', 'active', 'and')->count('id'),
            'total_payroll_runs' => PayrollRun::count('id'),
            'pending_approvals'  => PayrollRun::where('status', '=', 'pending_approval', 'and')->count('id'),
            'total_disbursed'    => PayrollRun::where('status', '=', 'paid', 'and')->sum('total_amount'),
            'recent_runs'        => PayrollRun::with('creator')->latest()->take(5)->get(),
            'recent_audit_logs'  => AuditLog::with('user')->latest()->take(10)->get(),
        ]);
    }
}
