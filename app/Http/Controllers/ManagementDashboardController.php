<?php

namespace App\Http\Controllers;

use App\Models\AcademicTrack;
use App\Models\Application;
use App\Models\Enrollment;
use App\Models\ImpactMetric;
use App\Models\InvoicePayment;
use App\Models\SafeguardTicket;
use App\Models\Unit;
use Illuminate\View\View;

class ManagementDashboardController extends Controller
{
    public function index(): View
    {
        $totalApplications = Application::count();
        $totalAdmitted = Application::where('status', 'admitted')->count();
        $totalEnrollments = Enrollment::count();
        $verifiedRevenue = (float) InvoicePayment::where('status', 'verified')->sum('net_payable');
        $worldBankWaivers = InvoicePayment::where('waiver_type', 'world_bank_full_grant')->count();
        $openSafeguards = SafeguardTicket::whereIn('status', ['open', 'investigating', 'escalated'])->count();

        // Track breakdown (A - E)
        $trackStats = AcademicTrack::withCount([
            'applications',
            'applications as admitted_count' => fn ($q) => $q->where('status', 'admitted'),
            'enrollments',
        ])->orderBy('id')->get();

        // Unit breakdown (PROC, ENV, SOC)
        $unitStats = Unit::withCount([
            'applications',
            'applications as admitted_count' => fn ($q) => $q->where('status', 'admitted'),
            'enrollments',
            'courses',
        ])->orderBy('id')->get();

        // Gender Parity Breakdown (World Bank SPESSE Indicator)
        $maleCount = Application::where('gender', 'Male')->count();
        $femaleCount = Application::where('gender', 'Female')->count();
        $genderTotal = max($maleCount + $femaleCount, 1);
        $genderParity = [
            'male' => $maleCount,
            'female' => $femaleCount,
            'male_pct' => round(($maleCount / $genderTotal) * 100, 1),
            'female_pct' => round(($femaleCount / $genderTotal) * 100, 1),
        ];

        // Sector Representation Breakdown
        $sectorStats = [];
        foreach (Application::SECTORS as $sector) {
            $count = Application::where('sector_background', $sector)->count();
            $sectorStats[] = [
                'sector' => $sector,
                'count' => $count,
                'pct' => $totalApplications > 0 ? round(($count / $totalApplications) * 100, 1) : 0,
            ];
        }

        $impactMetrics = ImpactMetric::active()->get();

        return view('portal.management.dashboard', compact(
            'totalApplications',
            'totalAdmitted',
            'totalEnrollments',
            'verifiedRevenue',
            'worldBankWaivers',
            'openSafeguards',
            'trackStats',
            'unitStats',
            'genderParity',
            'sectorStats',
            'impactMetrics'
        ));
    }
}
