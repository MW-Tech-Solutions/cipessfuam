<?php

namespace Database\Seeders;

use App\Models\AcademicTrack;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\CourseRegistration;
use App\Models\Enrollment;
use App\Models\InvoicePayment;
use App\Models\PostBulletin;
use App\Models\SafeguardTicket;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperationalSeeder extends Seeder
{
    public function run(): void
    {
        $mediaUser = User::where('email', 'media@cipessfuam.edu.ng')->first();
        $admissionsUser = User::where('email', 'admissions@cipessfuam.edu.ng')->first();
        $bursaryUser = User::where('email', 'bursary@cipessfuam.edu.ng')->first();
        $safeguardsUser = User::where('email', 'safeguards@cipessfuam.edu.ng')->first();
        $applicantUser = User::where('email', 'applicant@cipessfuam.edu.ng')->first();
        $studentUser = User::where('email', 'student@cipessfuam.edu.ng')->first();

        $procUnit = Unit::where('code', 'PROC')->first();
        $envUnit = Unit::where('code', 'ENV')->first();
        $socUnit = Unit::where('code', 'SOC')->first();

        $trackA = AcademicTrack::where('track_code', 'Track A')->first();
        $trackB = AcademicTrack::where('track_code', 'Track B')->first();
        $trackC = AcademicTrack::where('track_code', 'Track C')->first();

        // 4 Current 2026 News, Events & Quarterly Bulletins
        $posts = [
            [
                'type' => 'announcement',
                'title' => '2026/2027 Admissions Open for IPESS Tracks A, B, C & D Programmes',
                'slug' => '2026-2027-admissions-open-tracks-a-to-d',
                'summary' => 'Applications are now invited from suitably qualified candidates across public, private, and civil society sectors for the 2026/2027 academic session at IPESS-JOSTUM.',
                'body' => "The Institute of Procurement, Environmental and Social Standards (IPESS), Joseph Sarwuan Tarka University, Makurdi (JOSTUM), hereby announces the opening of online applications for the 2026/2027 academic session across Tracks A (Short Executive Courses), B (Advanced Certificate - World Bank Sponsored), C (Post-Graduate Diploma), and D (MSc and PhD).\n\nProspective applicants should register on the IPESS Admissions Portal, complete the five-step digital application form, upload required credentials, and monitor verification status directly from their dashboard.\n\nFor inquiries, contact the Admissions Desk on +234 8066 321 522 or email cipess@cipessfuam.edu.ng.",
                'event_date' => null,
                'expires_at' => '2027-01-31',
                'is_featured' => true,
                'status' => 'published',
                'author_id' => $mediaUser->id,
                'published_at' => now()->subDays(12),
            ],
            [
                'type' => 'news',
                'title' => 'IPESS-JOSTUM Surpasses 1,050 Trained PESS Professionals Across Nigeria',
                'slug' => 'ipess-jostum-surpasses-1050-trained-pess-professionals',
                'summary' => 'Centre Leader Prof. Lami Angela Nnamonu highlights milestone M&E impact figures during the 2026 SPESSE Joint Implementation Support Mission.',
                'body' => "The Institute of Procurement, Environmental and Social Standards (IPESS) at Joseph Sarwuan Tarka University, Makurdi has recorded a major milestone under the World Bank-sponsored SPESSE Project, surpassing 1,053 trained participants and 798 completed specialized courses across Federal and State MDAs, private enterprises, and civil society organizations.\n\nSpeaking during the 2026 quarterly review, the Centre Leader and Director, Professor Lami Angela Nnamonu (FICCON, FCSN), commended the Vice-Chancellor, Engr. Professor Isaac N. Itodo, and the three Deputy Centre Leaders for maintaining rigorous academic quality and strong gender inclusion across all cohorts.",
                'event_date' => null,
                'expires_at' => null,
                'is_featured' => true,
                'status' => 'published',
                'author_id' => $mediaUser->id,
                'published_at' => now()->subDays(8),
            ],
            [
                'type' => 'event',
                'title' => '2026 National Executive Workshop on World Bank ESF & E-Procurement Compliance',
                'slug' => '2026-national-executive-workshop-esf-eprocurement',
                'summary' => 'A three-day intensive stakeholder workshop hosted at the IPESS Complex, JOSTUM Makurdi for MDA Procurement, Environmental, and Social Safeguards Directors.',
                'body' => "IPESS-JOSTUM in collaboration with partner Federal and State Ministries, Departments and Agencies will convene the 2026 National Executive Workshop on World Bank Environmental and Social Framework (ESF) Implementation and Digital E-Procurement Governance.\n\nKey sessions will be led by Prof. Simon Tersoo Kpelai (Procurement Management), Prof. Rufus Sha'ato (Environmental Sustainability), and Prof. Adolphus Angol Naswem (Sustainable Social Development). Participants will receive executive certificates of participation.",
                'event_date' => '2026-12-22',
                'expires_at' => null,
                'is_featured' => false,
                'status' => 'published',
                'author_id' => $mediaUser->id,
                'published_at' => now()->subDays(5),
            ],
            [
                'type' => 'bulletin',
                'title' => 'IPESS-JOSTUM Quarterly Institutional Bulletin (Q3/Q4 2026 Edition)',
                'slug' => 'ipess-jostum-quarterly-bulletin-q3-q4-2026',
                'summary' => 'Official quarterly digest detailing SPESSE programme milestones, curriculum accreditation updates, gender parity analytics, and Safeguards Desk compliance reports.',
                'body' => "The Q3/Q4 2026 edition of the IPESS-JOSTUM Quarterly Bulletin documents our institutional progress in expanding sustainable procurement, environmental impact assessment, and social development capacity in North-Central Nigeria and beyond.\n\nHighlights include the readiness roadmap for Track E (4-Year BSc Programme), upgraded digital admissions and Remita bursary verification workflows, and expanded MDA industry partnerships.",
                'event_date' => null,
                'expires_at' => null,
                'is_featured' => false,
                'status' => 'published',
                'author_id' => $mediaUser->id,
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $post) {
            PostBulletin::updateOrCreate(['slug' => $post['slug']], $post);
        }

        // Sample Application 1: Admitted & Enrolled Student (Terna David Orngu)
        $appAdmitted = Application::updateOrCreate(
            ['application_number' => 'IPESS/2026/TRK-C/0001'],
            [
                'user_id' => $studentUser->id,
                'academic_track_id' => $trackC->id,
                'unit_id' => $procUnit->id,
                'surname' => 'Orngu',
                'first_name' => 'Terna',
                'other_names' => 'David',
                'gender' => 'Male',
                'date_of_birth' => '1993-05-14',
                'nationality' => 'Nigerian',
                'state_of_origin' => 'Benue',
                'lga' => 'Makurdi',
                'sector_background' => 'State Civil Service',
                'organization_name' => 'Benue State Bureau of Public Procurement',
                'current_rank' => 'Procurement Officer I',
                'highest_qualification' => 'BSc Economics',
                'institution_attended' => 'Benue State University, Makurdi',
                'graduation_year' => '2017',
                'cgpa_or_grade' => '3.72 / 5.00 (Second Class Upper)',
                'nysc_status' => 'Completed (2018)',
                'status' => 'admitted',
                'admin_remark' => 'All credentials verified. Eligible for Track C PGD in Procurement Management.',
                'reviewed_by' => $admissionsUser->id,
                'reviewed_at' => now()->subDays(10),
            ]
        );

        InvoicePayment::updateOrCreate(
            ['reference_code' => 'INV-IPESS-2026-0001'],
            [
                'application_id' => $appAdmitted->id,
                'user_id' => $studentUser->id,
                'amount' => $trackC->fee_amount,
                'waiver_type' => 'none',
                'net_payable' => $trackC->fee_amount,
                'remita_rrr' => '3408-9217-6642',
                'status' => 'verified',
                'verified_by' => $bursaryUser->id,
                'verified_at' => now()->subDays(9),
            ]
        );

        $enrollment = Enrollment::updateOrCreate(
            ['matric_or_trainee_id' => 'IPESS/JOSTUM/2026/PROC/001'],
            [
                'user_id' => $studentUser->id,
                'application_id' => $appAdmitted->id,
                'academic_track_id' => $trackC->id,
                'unit_id' => $procUnit->id,
                'academic_session' => '2026/2027',
                'enrollment_status' => 'active',
                'admitted_at' => now()->subDays(10),
            ]
        );

        $pgdProcCourses = Course::where('unit_id', $procUnit->id)
            ->where('academic_track_id', $trackC->id)
            ->get();

        foreach ($pgdProcCourses as $index => $course) {
            CourseRegistration::updateOrCreate(
                [
                    'enrollment_id' => $enrollment->id,
                    'course_id' => $course->id,
                    'session' => '2026/2027',
                ],
                [
                    'status' => $index === 0 ? 'completed' : 'approved',
                    'score' => $index === 0 ? 78.50 : null,
                    'grade' => $index === 0 ? 'A' : null,
                ]
            );
        }

        // Sample Application 2: Submitted (Amina Yusuf Ibrahim - Track B World Bank Sponsored)
        $appSubmitted = Application::updateOrCreate(
            ['application_number' => 'IPESS/2026/TRK-B/0002'],
            [
                'user_id' => $applicantUser->id,
                'academic_track_id' => $trackB->id,
                'unit_id' => $envUnit->id,
                'surname' => 'Ibrahim',
                'first_name' => 'Amina',
                'other_names' => 'Yusuf',
                'gender' => 'Female',
                'date_of_birth' => '1996-09-21',
                'nationality' => 'Nigerian',
                'state_of_origin' => 'Nasarawa',
                'lga' => 'Lafia',
                'sector_background' => 'Federal Civil Service',
                'organization_name' => 'Federal Ministry of Environment',
                'current_rank' => 'Environmental Scientific Officer II',
                'highest_qualification' => 'BSc Environmental Science',
                'institution_attended' => 'Joseph Sarwuan Tarka University, Makurdi',
                'graduation_year' => '2021',
                'cgpa_or_grade' => '4.12 / 5.00 (Second Class Upper)',
                'nysc_status' => 'Completed (2022)',
                'status' => 'submitted',
                'admin_remark' => null,
            ]
        );

        InvoicePayment::updateOrCreate(
            ['reference_code' => 'INV-IPESS-2026-0002'],
            [
                'application_id' => $appSubmitted->id,
                'user_id' => $applicantUser->id,
                'amount' => 0.00,
                'waiver_type' => 'world_bank_full_grant',
                'net_payable' => 0.00,
                'status' => 'waived',
                'verified_by' => $bursaryUser->id,
                'verified_at' => now()->subDays(3),
            ]
        );

        // Sample Application 3: Queried (Track A Executive Short Course)
        $appQueried = Application::updateOrCreate(
            ['application_number' => 'IPESS/2026/TRK-A/0003'],
            [
                'user_id' => $applicantUser->id,
                'academic_track_id' => $trackA->id,
                'unit_id' => $socUnit->id,
                'surname' => 'Ibrahim',
                'first_name' => 'Amina',
                'other_names' => 'Yusuf',
                'gender' => 'Female',
                'date_of_birth' => '1996-09-21',
                'nationality' => 'Nigerian',
                'state_of_origin' => 'Nasarawa',
                'lga' => 'Lafia',
                'sector_background' => 'NGO / Civil Society',
                'organization_name' => 'Middle Belt Sustainable Development Network',
                'current_rank' => 'Community Safeguards Analyst',
                'highest_qualification' => 'BSc Environmental Science',
                'institution_attended' => 'Joseph Sarwuan Tarka University, Makurdi',
                'graduation_year' => '2021',
                'cgpa_or_grade' => '4.12 / 5.00',
                'nysc_status' => 'Completed (2022)',
                'status' => 'queried',
                'admin_remark' => 'Please upload a clearer scanned copy of your Employment Nomination Letter from your organization.',
                'reviewed_by' => $admissionsUser->id,
                'reviewed_at' => now()->subDays(2),
            ]
        );

        InvoicePayment::updateOrCreate(
            ['reference_code' => 'INV-IPESS-2026-0003'],
            [
                'application_id' => $appQueried->id,
                'user_id' => $applicantUser->id,
                'amount' => $trackA->fee_amount,
                'waiver_type' => 'none',
                'net_payable' => $trackA->fee_amount,
                'status' => 'unpaid',
            ]
        );

        // 2 Sample Safeguard Tickets
        SafeguardTicket::updateOrCreate(
            ['tracking_token' => 'SGM-2026-84920'],
            [
                'category' => 'Grievance Redress',
                'is_anonymous' => false,
                'reporter_name' => 'Chukwuemeka Okafor',
                'reporter_email' => 'c.okafor@example.org',
                'reporter_phone' => '+234 8091 223 411',
                'incident_date' => '2026-11-18',
                'location' => 'IPESS Lecture Hall B, JOSTUM',
                'subject' => 'Delay in Issuance of Track A Executive Workshop Certificate',
                'description' => 'I completed the October 2026 Track A Environmental Safeguards short course and submitted all module assessments, but have not yet received notification regarding certificate collection.',
                'priority' => 'standard',
                'status' => 'investigating',
                'resolution_notes' => 'Admissions and Programme Registry have been contacted to confirm batch printing status. Update expected within 48 hours.',
                'assigned_to' => $safeguardsUser->id,
            ]
        );

        SafeguardTicket::updateOrCreate(
            ['tracking_token' => 'SGM-2026-91405'],
            [
                'category' => 'Journey Management Advisory',
                'is_anonymous' => true,
                'reporter_name' => null,
                'reporter_email' => null,
                'reporter_phone' => null,
                'incident_date' => '2026-11-28',
                'location' => 'Makurdi - North Bank Corridor',
                'subject' => 'Request for Evening Fieldwork Shuttle Escort Protocol',
                'description' => 'Track C Environmental Sustainability field sampling group requests confirmation of university shuttle departure schedules and safety focal point contacts for late-afternoon field visits.',
                'priority' => 'high',
                'status' => 'resolved',
                'resolution_notes' => 'Journey Management Desk issued updated 2026 fieldwork transit guidelines and assigned a dedicated campus safety liaison officer to all off-campus practical sessions.',
                'assigned_to' => $safeguardsUser->id,
                'resolved_at' => now()->subDays(1),
            ]
        );

        // Initial Audit Log entry
        if (AuditLog::count() === 0) {
            AuditLog::create([
                'user_id' => User::where('role', 'super_admin')->value('id'),
                'action' => 'system.seeded',
                'auditable_type' => 'System',
                'auditable_id' => null,
                'new_values' => ['message' => 'IPESS-JOSTUM institutional database initialized with SPESSE records.'],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Artisan Seeder',
                'created_at' => now(),
            ]);
        }
    }
}
