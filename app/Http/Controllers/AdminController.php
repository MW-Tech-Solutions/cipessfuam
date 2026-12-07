<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SiteSetting;
use App\Models\Unit;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\MysqliConnectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function __construct(private readonly MysqliConnectionService $mysqliService)
    {
    }

    public function dashboard(): View
    {
        $users = User::with('unit')->orderBy('role')->orderBy('name')->paginate(15, ['*'], 'users_page');
        $units = Unit::orderBy('id')->get();
        $settings = SiteSetting::orderBy('group')->orderBy('key')->get();
        $auditLogs = AuditLog::with('user')->latest('created_at')->paginate(20, ['*'], 'logs_page');
        $dbHealth = $this->mysqliService->getHealthDiagnostics();

        return view('portal.admin.dashboard', compact('users', 'units', 'settings', 'auditLogs', 'dbHealth'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'unit_id' => ['nullable', 'exists:units,id'],
            'staff_or_matric_no' => ['nullable', 'string', 'max:64', 'unique:users,staff_or_matric_no'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'unit_id' => $validated['unit_id'] ?? null,
            'staff_or_matric_no' => $validated['staff_or_matric_no'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        AuditLogger::log('admin.user_created', $user, null, ['email' => $user->email, 'role' => $user->role]);

        return back()->with('success', "User account for {$user->name} ({$user->role_label}) created.");
    }

    public function toggleUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own active Super Administrator account.');
        }

        $old = $user->is_active;
        $user->update(['is_active' => ! $old]);

        AuditLogger::log('admin.user_toggled', $user, ['is_active' => $old], ['is_active' => $user->is_active]);

        return back()->with('success', "Account {$user->email} is now " . ($user->is_active ? 'Active' : 'Deactivated') . '.');
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'unit_id' => ['nullable', 'exists:units,id'],
        ]);

        $old = $user->only(['role', 'unit_id']);
        $user->update([
            'role' => $validated['role'],
            'unit_id' => $validated['unit_id'] ?? null,
        ]);

        AuditLogger::log('admin.user_role_updated', $user, $old, $validated);

        return back()->with('success', "Role assignment updated for {$user->name}.");
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        AuditLogger::log('admin.site_settings_updated');

        return back()->with('success', 'Institutional Site Settings updated.');
    }

    public function downloadSqlBackup(): Response
    {
        $sql = $this->mysqliService->generateSqlBackup();
        $filename = 'ipess_jostum_db_backup_' . now()->format('Ymd_His') . '.sql';

        AuditLogger::log('admin.mysqli_sql_backup_downloaded', null, null, ['filename' => $filename]);

        return response($sql, 200, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportTableCsv(string $table): StreamedResponse
    {
        $exported = $this->mysqliService->exportTableData($table);
        $filename = "ipess_{$table}_" . now()->format('Ymd_His') . '.csv';

        AuditLogger::log('admin.mysqli_table_exported', null, null, ['table' => $table]);

        return response()->streamDownload(function () use ($exported) {
            $out = fopen('php://output', 'w');
            if (! empty($exported['headers'])) {
                fputcsv($out, $exported['headers']);
                foreach ($exported['rows'] as $row) {
                    fputcsv($out, $row);
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
