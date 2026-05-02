<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller {
    public function index(Request $request) {
        $search = $request->string('search')->toString();

        $employees = Employee::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('employee_id', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', compact('employees', 'search'));
    }

    public function create() {
        return view('employees.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name'                 => 'required|string',
            'email'                => ['required', 'email', Rule::unique('employees', 'email'), Rule::unique('users', 'email')],
            'phone'                => 'required|string',
            'department'           => 'required|string',
            'position'             => 'required|string',
            'base_salary'          => 'required|numeric|min:0',
            'housing_allowance'    => 'nullable|numeric|min:0',
            'transport_allowance'  => 'nullable|numeric|min:0',
            'tax_rate'             => 'nullable|numeric|min:0|max:100',
            'pension_rate'         => 'nullable|numeric|min:0|max:100',
            'mobile_money_number'  => 'nullable|string',
            'bank_name'            => 'nullable|string',
            'account_number'       => 'nullable|string',
            'payment_method'       => 'required|in:bank,mobile_money',
            'password'             => 'required|string|min:6',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'employee',
        ]);

        $empId = 'EMP-' . strtoupper(substr($data['department'], 0, 3)) . '-' . str_pad(Employee::count('id') + 1, 4, '0', STR_PAD_LEFT);
        unset($data['password']);

        $employee = Employee::create(array_merge($data, [
            'user_id'     => $user->id,
            'employee_id' => $empId,
        ]));

        AuditService::log('employee_created', 'Employee', $employee->id, ['name' => $employee->name]);
        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee) {
        $employee->load(['user', 'payrollItems.payrollRun']);
        return view('employees.show', compact('employee'));
    }

    public function myProfile(Request $request) {
        $employee = Employee::where('user_id', '=', $request->user()->id, 'and')
                    ->with(['payrollItems' => fn($q) => $q->latest()->take(12)])
                    ->firstOrFail();
        return view('employee.profile', compact('employee'));
    }
}
