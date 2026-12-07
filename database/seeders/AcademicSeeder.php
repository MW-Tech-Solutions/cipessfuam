<?php

namespace Database\Seeders;

use App\Models\AcademicTrack;
use App\Models\Course;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = [
            [
                'track_code' => 'Track A',
                'title' => 'Short Executive Certificate Courses',
                'slug' => 'track-a-short-executive-courses',
                'category' => 'executive_short',
                'duration' => '2 - 6 Weeks',
                'delivery_mode' => 'Blended (In-Person Executive Intensive & Virtual)',
                'target_audience' => 'Serving civil servants, procurement directors, environmental officers, social safeguards specialists, and private sector executives.',
                'entry_requirements' => 'Minimum of OND, HND, or Bachelor\'s Degree with relevant public or private sector work experience.',
                'fee_amount' => 75000.00,
                'funding_type' => 'subsidized',
                'admission_status' => 'open',
                'application_deadline' => '2026-11-30',
                'is_active' => true,
            ],
            [
                'track_code' => 'Track B',
                'title' => 'Advanced Certificate Courses',
                'slug' => 'track-b-advanced-certificate',
                'category' => 'executive_short',
                'duration' => '3 - 6 Months',
                'delivery_mode' => 'Hybrid (Weekend & Modular Intensive)',
                'target_audience' => 'Early-career practitioners, MDA technical officers, NGO field staff, and qualified secondary school leavers.',
                'entry_requirements' => 'Five (5) O-Level credits including English and Mathematics, or OND/NCE/Degree in any discipline.',
                'fee_amount' => 0.00,
                'funding_type' => 'world_bank_sponsored',
                'admission_status' => 'open',
                'application_deadline' => '2026-10-31',
                'is_active' => true,
            ],
            [
                'track_code' => 'Track C',
                'title' => 'Post-Graduate Diploma (PGD) in PESS',
                'slug' => 'track-c-post-graduate-diploma',
                'category' => 'academic_degree',
                'duration' => '12 Months (2 Semesters)',
                'delivery_mode' => 'Full-Time & Executive Weekend',
                'target_audience' => 'First Degree and HND holders seeking formal postgraduate specialization in Procurement, Environmental, or Social Standards.',
                'entry_requirements' => 'Bachelor\'s Degree (minimum Third Class) or HND (minimum Lower Credit) from a recognized institution plus NYSC Discharge/Exemption Certificate.',
                'fee_amount' => 145000.00,
                'funding_type' => 'subsidized',
                'admission_status' => 'open',
                'application_deadline' => '2026-12-15',
                'is_active' => true,
            ],
            [
                'track_code' => 'Track D',
                'title' => "Master's Degree (Professional & Academic MSc) & PhD Programmes",
                'slug' => 'track-d-masters-and-phd',
                'category' => 'academic_degree',
                'duration' => '18 - 36 Months',
                'delivery_mode' => 'Full-Time / Modular Research',
                'target_audience' => 'University graduates, researchers, and senior practitioners pursuing Professional MSc, Academic MSc, or PhD qualifications.',
                'entry_requirements' => 'For MSc: Bachelor\'s Degree (min. Second Class Lower) or IPESS PGD (min. 3.50 CGPA). For PhD: Relevant MSc with min. 3.50/5.00 CGPA.',
                'fee_amount' => 220000.00,
                'funding_type' => 'subsidized',
                'admission_status' => 'open',
                'application_deadline' => '2026-12-20',
                'is_active' => true,
            ],
            [
                'track_code' => 'Track E',
                'title' => "4-Year Bachelor's Degree (BSc) Programme in PESS",
                'slug' => 'track-e-bachelors-degree',
                'category' => 'academic_degree',
                'duration' => '4 Years (8 Semesters)',
                'delivery_mode' => 'Full-Time Campus Based (JOSTUM)',
                'target_audience' => 'UTME candidates, Direct Entry applicants, and 200-Level inter-university transfer students (minimum 2.00 CGPA).',
                'entry_requirements' => 'Five (5) O-Level credits (English, Mathematics, and 3 relevant subjects) + UTME score meeting JOSTUM cutoff, or 200-Level Transfer with min. 2.00 CGPA.',
                'fee_amount' => 95000.00,
                'funding_type' => 'self_sponsored',
                'admission_status' => 'upcoming',
                'application_deadline' => '2027-03-31',
                'is_active' => true,
            ],
        ];

        $trackMap = [];
        foreach ($tracks as $track) {
            $model = AcademicTrack::updateOrCreate(['track_code' => $track['track_code']], $track);
            $trackMap[$track['track_code']] = $model->id;
        }

        $procId = Unit::where('code', 'PROC')->value('id');
        $envId = Unit::where('code', 'ENV')->value('id');
        $socId = Unit::where('code', 'SOC')->value('id');

        $courses = [
            // Procurement Management (5 courses)
            [
                'unit_id' => $procId,
                'academic_track_id' => $trackMap['Track A'],
                'course_code' => 'PRC-101',
                'course_title' => 'Public Procurement Act & World Bank Procurement Regulations',
                'credit_units' => 2,
                'semester' => 'Module',
                'facilitator_name' => 'Prof. Simon Tersoo Kpelai',
                'synopsis' => 'Comprehensive executive study of Nigeria\'s Public Procurement Act 2007, Bureau of Public Procurement (BPP) thresholds, and World Bank IPF Procurement Regulations.',
            ],
            [
                'unit_id' => $procId,
                'academic_track_id' => $trackMap['Track B'],
                'course_code' => 'PRC-202',
                'course_title' => 'E-Procurement Systems, Bid Evaluation & Contract Administration',
                'credit_units' => 3,
                'semester' => 'Module',
                'facilitator_name' => 'Dr. Terkura Iornumbe',
                'synopsis' => 'Hands-on training in digital tender portals, technical and financial bid evaluation matrices, contract award compliance, and variation order controls.',
            ],
            [
                'unit_id' => $procId,
                'academic_track_id' => $trackMap['Track C'],
                'course_code' => 'PRC-701',
                'course_title' => 'Strategic Supply Chain Governance & Sustainable Procurement',
                'credit_units' => 3,
                'semester' => 'First',
                'facilitator_name' => 'Prof. Simon Tersoo Kpelai',
                'synopsis' => 'Integrates lifecycle costing, green procurement criteria, supplier risk auditing, and ethical integrity pacts in public infrastructure delivery.',
            ],
            [
                'unit_id' => $procId,
                'academic_track_id' => $trackMap['Track C'],
                'course_code' => 'PRC-704',
                'course_title' => 'Procurement Auditing, Fraud Detection & Dispute Resolution',
                'credit_units' => 3,
                'semester' => 'Second',
                'facilitator_name' => 'Dr. Comfort Ene Agbo',
                'synopsis' => 'Covers forensic procurement auditing, red-flag detection in public tenders, debriefing protocols, and commercial arbitration.',
            ],
            [
                'unit_id' => $procId,
                'academic_track_id' => $trackMap['Track D'],
                'course_code' => 'PRC-805',
                'course_title' => 'Public-Private Partnerships (PPP) & Infrastructure Concessioning',
                'credit_units' => 3,
                'semester' => 'First',
                'facilitator_name' => 'Prof. Simon Tersoo Kpelai',
                'synopsis' => 'Advanced postgraduate analysis of ICRC PPP frameworks, project finance structuring, risk allocation, and sovereign guarantee governance.',
            ],

            // Environmental Sustainability (5 courses)
            [
                'unit_id' => $envId,
                'academic_track_id' => $trackMap['Track A'],
                'course_code' => 'ENV-101',
                'course_title' => 'Environmental & Social Impact Assessment (ESIA) Fundamentals',
                'credit_units' => 2,
                'semester' => 'Module',
                'facilitator_name' => "Prof. Rufus Sha'ato",
                'synopsis' => 'Practical overview of screening, scoping, baseline ecological sampling, impact mitigation hierarchies, and Federal Ministry of Environment EIA approvals.',
            ],
            [
                'unit_id' => $envId,
                'academic_track_id' => $trackMap['Track B'],
                'course_code' => 'ENV-203',
                'course_title' => 'Environmental Management Plans (EMP) & Site Compliance Monitoring',
                'credit_units' => 3,
                'semester' => 'Module',
                'facilitator_name' => 'Dr. Christopher Oche Eche',
                'synopsis' => 'Operationalizing ESMP checklists, air/water/soil monitoring instruments, contractor environmental compliance audits, and corrective action tracking.',
            ],
            [
                'unit_id' => $envId,
                'academic_track_id' => $trackMap['Track C'],
                'course_code' => 'ENV-702',
                'course_title' => 'Climate Change Adaptation, Carbon Accounting & Green Infrastructure',
                'credit_units' => 3,
                'semester' => 'First',
                'facilitator_name' => "Prof. Rufus Sha'ato",
                'synopsis' => 'Examines climate risk screening for capital projects, GHG inventory methods, nature-based solutions, and national climate policy alignment.',
            ],
            [
                'unit_id' => $envId,
                'academic_track_id' => $trackMap['Track D'],
                'course_code' => 'ENV-804',
                'course_title' => 'Hazardous Waste Management, Pollution Chemistry & Remediation',
                'credit_units' => 3,
                'semester' => 'Second',
                'facilitator_name' => 'Prof. Lami Angela Nnamonu',
                'synopsis' => 'Advanced scientific and regulatory study of industrial effluent control, hazardous chemical handling, contaminated site remediation, and ESS3 standards.',
            ],
            [
                'unit_id' => $envId,
                'academic_track_id' => $trackMap['Track E'],
                'course_code' => 'ENV-201',
                'course_title' => 'Principles of Ecological Safeguards & Biodiversity Conservation',
                'credit_units' => 3,
                'semester' => 'First',
                'facilitator_name' => 'Dr. Grace Dooshima Tyav',
                'synopsis' => 'Undergraduate foundation in habitat assessment, ecosystem services valuation, protected area laws, and sustainable natural resource stewardship.',
            ],

            // Sustainable Social Development (5 courses)
            [
                'unit_id' => $socId,
                'academic_track_id' => $trackMap['Track A'],
                'course_code' => 'SOC-101',
                'course_title' => 'Stakeholder Engagement Plans (SEP) & Grievance Redress Mechanisms',
                'credit_units' => 2,
                'semester' => 'Module',
                'facilitator_name' => 'Prof. Adolphus Angol Naswem',
                'synopsis' => 'Designing culturally appropriate stakeholder consultations, multi-tier grievance intake channels, and confidential case resolution workflows.',
            ],
            [
                'unit_id' => $socId,
                'academic_track_id' => $trackMap['Track B'],
                'course_code' => 'SOC-204',
                'course_title' => 'Gender Inclusion, Vulnerable Groups & SEAH Prevention',
                'credit_units' => 3,
                'semester' => 'Module',
                'facilitator_name' => 'Dr. Priscilla Mnguember Agber',
                'synopsis' => 'Equips field officers with survivor-centered protocols for preventing Sexual Exploitation, Abuse and Harassment (SEAH) and mainstreaming gender equity.',
            ],
            [
                'unit_id' => $socId,
                'academic_track_id' => $trackMap['Track C'],
                'course_code' => 'SOC-701',
                'course_title' => 'Land Acquisition, Resettlement Action Plans (RAP) & Livelihood Restoration',
                'credit_units' => 3,
                'semester' => 'First',
                'facilitator_name' => 'Prof. Adolphus Angol Naswem',
                'synopsis' => 'In-depth training on World Bank ESS5 involuntary resettlement principles, asset valuation, compensation transparency, and post-relocation livelihood monitoring.',
            ],
            [
                'unit_id' => $socId,
                'academic_track_id' => $trackMap['Track D'],
                'course_code' => 'SOC-803',
                'course_title' => 'Social Impact Assessment (SIA) & Community Development Agreements',
                'credit_units' => 3,
                'semester' => 'Second',
                'facilitator_name' => 'Dr. Moses Terwase Dzer',
                'synopsis' => 'Advanced methodologies in participatory social baselines, labor and working condition audits (ESS2), and enforceable community benefit agreements.',
            ],
            [
                'unit_id' => $socId,
                'academic_track_id' => $trackMap['Track E'],
                'course_code' => 'SOC-202',
                'course_title' => 'Introduction to Social Accountability & Participatory Governance',
                'credit_units' => 3,
                'semester' => 'Second',
                'facilitator_name' => 'Dr. Priscilla Mnguember Agber',
                'synopsis' => 'Undergraduate introduction to citizen scorecards, social audits, institutional transparency, and inclusive public service delivery.',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(['course_code' => $course['course_code']], $course);
        }
    }
}
