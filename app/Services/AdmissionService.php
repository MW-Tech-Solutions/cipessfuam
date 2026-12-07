<?php

namespace App\Services;

use App\Models\AcademicTrack;
use App\Models\Application;
use App\Models\Enrollment;
use App\Models\InvoicePayment;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdmissionService
{
    public function generateApplicationNumber(AcademicTrack $track): string
    {
        $year = now()->format('Y');
        $shortTrack = strtoupper(str_replace(' ', '-', str_replace('Track ', 'TRK-', $track->track_code)));
        $prefix = "IPESS/{$year}/{$shortTrack}/";

        $last = Application::where('application_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextSeq = 1;
        if ($last) {
            $parts = explode('/', $last->application_number);
            $nextSeq = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    public function generateMatricOrTraineeId(Application $application): string
    {
        $year = now()->format('Y');
        $unitCode = strtoupper($application->unit->code);
        $prefix = "IPESS/JOSTUM/{$year}/{$unitCode}/";

        $count = Enrollment::where('matric_or_trainee_id', 'like', $prefix . '%')->count();
        $seq = $count + 1;

        do {
            $candidate = $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $exists = Enrollment::where('matric_or_trainee_id', $candidate)->exists();
            $seq++;
        } while ($exists);

        return $candidate;
    }

    public function ensureInvoiceForApplication(Application $application): InvoicePayment
    {
        if ($application->invoice) {
            return $application->invoice;
        }

        $track = $application->academicTrack;
        $isWorldBankGrant = $track->funding_type === 'world_bank_sponsored';
        $amount = (float) $track->fee_amount;
        $waiverType = $isWorldBankGrant ? 'world_bank_full_grant' : 'none';
        $netPayable = $isWorldBankGrant ? 0.00 : $amount;
        $status = $isWorldBankGrant ? 'waived' : 'unpaid';

        return InvoicePayment::create([
            'reference_code' => 'INV-IPESS-' . now()->format('Y') . '-' . strtoupper(Str::random(6)),
            'application_id' => $application->id,
            'user_id' => $application->user_id,
            'amount' => $amount,
            'waiver_type' => $waiverType,
            'net_payable' => $netPayable,
            'status' => $status,
            'verified_at' => $isWorldBankGrant ? now() : null,
        ]);
    }

    public function transitionStatus(Application $application, string $newStatus, User $actor, ?string $remark = null): Application
    {
        return DB::transaction(function () use ($application, $newStatus, $actor, $remark) {
            $oldStatus = $application->status;

            $application->update([
                'status' => $newStatus,
                'admin_remark' => $remark !== null ? $remark : $application->admin_remark,
                'reviewed_by' => $actor->id,
                'reviewed_at' => now(),
            ]);

            if ($newStatus === 'admitted') {
                $this->admitApplicant($application);
            }

            AuditLogger::log(
                'application.status_changed',
                $application,
                ['status' => $oldStatus],
                ['status' => $newStatus, 'admin_remark' => $remark]
            );

            return $application->fresh(['enrollment', 'invoice', 'academicTrack', 'unit']);
        });
    }

    protected function admitApplicant(Application $application): Enrollment
    {
        $application->loadMissing(['unit', 'academicTrack', 'user', 'invoice']);

        $this->ensureInvoiceForApplication($application);

        $existing = Enrollment::where('application_id', $application->id)->first();
        if ($existing) {
            return $existing;
        }

        $matricId = $this->generateMatricOrTraineeId($application);
        $session = SiteSetting::getValue('academic_session', '2026/2027');

        $enrollment = Enrollment::create([
            'user_id' => $application->user_id,
            'application_id' => $application->id,
            'matric_or_trainee_id' => $matricId,
            'academic_track_id' => $application->academic_track_id,
            'unit_id' => $application->unit_id,
            'academic_session' => $session,
            'enrollment_status' => 'active',
            'admitted_at' => now(),
        ]);

        // Upgrade applicant user to student role & assign matric number if they are an applicant
        $user = $application->user;
        if ($user && in_array($user->role, ['applicant', 'public'], true)) {
            $user->update([
                'role' => 'student',
                'staff_or_matric_no' => $matricId,
                'unit_id' => $application->unit_id,
            ]);
        }

        AuditLogger::log('enrollment.created', $enrollment, null, [
            'matric_or_trainee_id' => $matricId,
            'academic_session' => $session,
        ]);

        return $enrollment;
    }
}
