<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use App\Services\MysqliConnectionService;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class IpessPlatformVerificationTest extends TestCase
{
    public function test_all_public_pages_render_cleanly(): void
    {
        $publicUrls = [
            '/',
            '/about',
            '/management',
            '/units/procurement-management',
            '/units/environmental-sustainability',
            '/units/sustainable-social-development',
            '/programs',
            '/media',
            '/media/2026-2027-admissions-open-tracks-a-to-d',
            '/faqs',
            '/contact',
            '/safeguards',
            '/safeguards/track?token=SGM-2026-84920',
            '/login',
            '/register',
        ];

        foreach ($publicUrls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200, "Failed rendering public URL: {$url}");
        }

        // Verify exact UTF-8 rendering of Sha'ato (escaped cleanly by Blade) and leadership names
        $this->get('/management')
            ->assertSee("PROFESSOR RUFUS SHA'ATO")
            ->assertSee('PROFESSOR LAMI ANGELA NNAMONU')
            ->assertSee('ENGR. PROFESSOR ISAAC N. ITODO');
    }

    public function test_all_role_dashboards_and_exports_render_cleanly(): void
    {
        $roleEndpoints = [
            'applicant@cipessfuam.edu.ng' => ['/applicant/dashboard', '/applicant/apply'],
            'student@cipessfuam.edu.ng' => ['/student/dashboard', '/student/course-form', '/student/certificate'],
            'admissions@cipessfuam.edu.ng' => ['/admissions/dashboard'],
            'procurement.coord@cipessfuam.edu.ng' => ['/coordinator/dashboard'],
            'bursary@cipessfuam.edu.ng' => ['/bursary/dashboard', '/bursary/export-csv'],
            'safeguards@cipessfuam.edu.ng' => ['/safeguards-admin/dashboard'],
            'media@cipessfuam.edu.ng' => ['/cms/dashboard'],
            'director@cipessfuam.edu.ng' => ['/management-dashboard'],
            'admin@cipessfuam.edu.ng' => ['/admin/dashboard', '/admin/db/backup-sql', '/admin/db/export/units'],
        ];

        foreach ($roleEndpoints as $email => $urls) {
            $user = User::where('email', $email)->firstOrFail();
            foreach ($urls as $url) {
                $response = $this->actingAs($user)->get($url);
                $response->assertStatus(200, "Failed rendering {$url} for {$email}");
            }
        }

        // Verify admitted student's printable admission letter & admissions dossier view
        $student = User::where('email', 'student@cipessfuam.edu.ng')->firstOrFail();
        $admittedApp = Application::where('user_id', $student->id)->where('status', 'admitted')->firstOrFail();
        $this->actingAs($student)->get('/applicant/admission-letter/' . $admittedApp->id)
            ->assertStatus(200)
            ->assertSee('Offer of Provisional Admission');

        $admissions = User::where('email', 'admissions@cipessfuam.edu.ng')->firstOrFail();
        $this->actingAs($admissions)->get('/admissions/applications/' . $admittedApp->id)
            ->assertStatus(200);
    }

    public function test_mysqli_service_health_diagnostics(): void
    {
        $service = new MysqliConnectionService();
        $diag = $service->getHealthDiagnostics();

        $this->assertTrue($diag['connected']);
        $this->assertEquals('ipess_jostum_db', $diag['database']);
        $this->assertEquals('utf8mb4', $diag['schema_charset']);
        $this->assertGreaterThanOrEqual(16, $diag['table_count']);
    }

    public function test_dynamic_track_pricing_update_reflects_on_public_pages(): void
    {
        $admin = User::where('email', 'admin@cipessfuam.edu.ng')->firstOrFail();
        $track = \App\Models\AcademicTrack::where('track_code', 'Track A')->firstOrFail();
        $originalFee = $track->fee_amount;

        $this->actingAs($admin)->put('/admin/tracks/' . $track->id, [
            'title' => $track->title,
            'duration' => $track->duration,
            'delivery_mode' => $track->delivery_mode,
            'fee_amount' => 88500.00,
            'funding_type' => $track->funding_type,
            'admission_status' => $track->admission_status,
            'application_deadline' => $track->application_deadline?->format('Y-m-d'),
            'target_audience' => $track->target_audience,
            'entry_requirements' => $track->entry_requirements,
            'is_active' => 1,
        ])->assertRedirect();

        $this->get('/')->assertSee('88,500.00');
        $this->get('/programs')->assertSee('88,500.00');

        // Restore original seeded fee
        $track->update(['fee_amount' => $originalFee]);
    }

    public function test_strict_zero_emoji_and_zero_todo_compliance(): void
    {
        $dirs = [
            base_path('app'),
            base_path('database/migrations'),
            base_path('database/seeders'),
            base_path('resources/views'),
            base_path('routes'),
            base_path('public/css'),
        ];

        $emojiPattern = '/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u';

        foreach ($dirs as $dir) {
            foreach (File::allFiles($dir) as $file) {
                $content = File::get($file->getPathname());
                $this->assertDoesNotMatchRegularExpression(
                    $emojiPattern,
                    $content,
                    'Unicode emoji found in ' . $file->getPathname()
                );
                $this->assertStringNotContainsString(
                    '// TODO',
                    $content,
                    'TODO placeholder found in ' . $file->getPathname()
                );
            }
        }
    }
}
