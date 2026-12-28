<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use App\Models\UserBranchRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    private const STAFF_ROLES = ['admin_cabang', 'kurir', 'kasir'];

    public function index(): View
    {
        $employees = User::query()
            ->whereHas('branchRoles.role', fn ($q) => $q->whereIn('name', self::STAFF_ROLES))
            ->with(['branchRoles.branch', 'branchRoles.role'])
            ->orderBy('name')
            ->paginate(12);

        $branches = Branch::query()->orderBy('name')->get();
        $roles = Role::query()->whereIn('name', self::STAFF_ROLES)->orderBy('display_name')->get();

        return view('owner.employees.index', compact('employees', 'branches', 'roles'));
    }

    public function create(): View
    {
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();
        $roles = Role::query()->whereIn('name', self::STAFF_ROLES)->orderBy('display_name')->get();

        return view('owner.employees.create', compact('branches', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'branch_id' => ['required', 'exists:branches,id'],
            'role_name' => ['required', Rule::in(self::STAFF_ROLES)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $role = Role::query()->where('name', $validated['role_name'])->firstOrFail();

        DB::transaction(function () use ($validated, $role, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            UserBranchRole::create([
                'user_id' => $user->id,
                'branch_id' => $validated['branch_id'],
                'role_id' => $role->id,
                'is_primary' => true,
            ]);
        });

        return redirect()
            ->route('owner.employees.index')
            ->with('success', 'Karyawan baru berhasil ditambahkan dan ditugaskan ke cabang.');
    }

    public function edit(User $employee): View
    {
        $employee->load(['branchRoles.branch', 'branchRoles.role']);
        $assignment = $employee->branchRoles->first();
        $branches = Branch::query()->orderBy('name')->get();
        $roles = Role::query()->whereIn('name', self::STAFF_ROLES)->orderBy('display_name')->get();

        return view('owner.employees.edit', compact('employee', 'assignment', 'branches', 'roles'));
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($employee->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
            'branch_id' => ['required', 'exists:branches,id'],
            'role_name' => ['required', Rule::in(self::STAFF_ROLES)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $role = Role::query()->where('name', $validated['role_name'])->firstOrFail();

        DB::transaction(function () use ($employee, $validated, $role, $request) {
            $payload = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = $validated['password'];
            }

            $employee->update($payload);

            UserBranchRole::query()->where('user_id', $employee->id)->delete();
            UserBranchRole::create([
                'user_id' => $employee->id,
                'branch_id' => $validated['branch_id'],
                'role_id' => $role->id,
                'is_primary' => true,
            ]);
        });

        return redirect()
            ->route('owner.employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(User $employee): RedirectResponse
    {
        if ($employee->hasGlobalRole('owner')) {
            return back()->withErrors(['employee' => 'Akun Owner tidak dapat dihapus dari menu karyawan.']);
        }

        $employee->delete();

        return redirect()
            ->route('owner.employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
