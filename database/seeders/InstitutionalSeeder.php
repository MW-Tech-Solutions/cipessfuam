<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\ImpactMetric;
use App\Models\LeadershipProfile;
use App\Models\SiteSetting;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class InstitutionalSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'institution_name', 'value' => 'Institute of Procurement, Environmental and Social Standards (IPESS)', 'group' => 'general'],
            ['key' => 'institution_short', 'value' => 'IPESS - JOSTUM', 'group' => 'general'],
            ['key' => 'host_university', 'value' => 'Joseph Sarwuan Tarka University, Makurdi (JOSTUM)', 'group' => 'general'],
            ['key' => 'official_phone', 'value' => '+234 8066 321 522', 'group' => 'contact'],
            ['key' => 'official_email', 'value' => 'cipess@cipessfuam.edu.ng', 'group' => 'contact'],
            ['key' => 'campus_address', 'value' => 'IPESS Complex, Joseph Sarwuan Tarka University, Makurdi (JOSTUM), Benue State, Nigeria', 'group' => 'contact'],
            ['key' => 'office_hours', 'value' => 'Mon - Fri: 8:00 AM - 5:00 PM | Sat: 9:00 AM - 3:00 PM', 'group' => 'contact'],
            ['key' => 'academic_session', 'value' => '2026/2027', 'group' => 'admissions'],
            ['key' => 'admission_banner_status', 'value' => '2026/2027 Admissions Open for Tracks A - D', 'group' => 'admissions'],
            [
                'key' => 'centre_leader_welcome',
                'value' => "On behalf of the Vice-Chancellor of Joseph Sarwuan Tarka University, Makurdi (JOSTUM), Engr. Professor Isaac N. Itodo (FNSE, FAENG, NPON), and the entire Management Committee, it is my distinct privilege to welcome you to the Institute of Procurement, Environmental and Social Standards (IPESS).\n\nEstablished as a World Bank-sponsored Centre of Excellence under the Sustainable Procurement, Environmental and Social Standards Enhancement (SPESSE) Project in partnership with the National Universities Commission (NUC) and the Federal Ministry of Finance, our raison d'etre is to build sustainable human capacity across Nigeria's public and private sectors.\n\nThrough our five structured academic and executive tracks (Tracks A through E) spanning Procurement Management, Environmental Sustainability, and Sustainable Social Development, IPESS equips civil servants, industry practitioners, non-governmental actors, and university scholars with globally benchmarked competencies, ethical leadership, and practical field readiness. We invite prospective applicants, partner MDAs, and institutional stakeholders to explore our programmes and join us in advancing transparent governance and sustainable national development.\n\nProfessor Lami Angela Nnamonu (FICCON, FCSN)\nCentre Leader and Director, IPESS - JOSTUM",
                'group' => 'leadership',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $units = [
            [
                'code' => 'PROC',
                'name' => 'Procurement Management',
                'slug' => 'procurement-management',
                'icon_class' => 'bi-briefcase-fill',
                'tagline' => 'Transparent public and corporate procurement governance, supply chain integrity, and value-for-money contract administration.',
                'overview' => 'The Procurement Management Unit trains procurement officers, contract administrators, project managers, and fresh graduates in internationally recognized public procurement law, World Bank Procurement Regulations, e-Procurement workflows, bid evaluation, and ethical supply chain management.',
                'objectives' => [
                    'Develop skilled procurement professionals compliant with the Public Procurement Act and World Bank IPF Procurement Regulations.',
                    'Strengthen institutional capacity for transparent tendering, bid evaluation, and contract lifecycle management.',
                    'Promote sustainable green procurement and anti-corruption safeguards across Federal and State MDAs.',
                    'Equip graduates with digital e-Procurement, logistics analytics, and strategic sourcing skills.',
                ],
                'prospectus_pdf_path' => 'prospectuses/procurement-management.pdf',
            ],
            [
                'code' => 'ENV',
                'name' => 'Environmental Sustainability',
                'slug' => 'environmental-sustainability',
                'icon_class' => 'bi-tree-fill',
                'tagline' => 'Environmental impact assessment, climate resilience, ecological safeguards, and regulatory compliance for sustainable projects.',
                'overview' => 'The Environmental Sustainability Unit builds multidisciplinary expertise in Environmental and Social Impact Assessment (ESIA), Environmental Management Plans (EMP), pollution control, biodiversity conservation, climate change adaptation, and World Bank Environmental and Social Framework (ESF) compliance.',
                'objectives' => [
                    'Train practitioners to conduct rigorous Environmental Impact Assessments (EIA) and Environmental Audits.',
                    'Build technical proficiency in World Bank Environmental Standards (ESS1, ESS3, ESS6) and national NESREA regulations.',
                    'Foster research and practical solutions for climate resilience, waste management, and ecological restoration.',
                    'Prepare environmental safeguard officers for infrastructure, agriculture, energy, and urban development projects.',
                ],
                'prospectus_pdf_path' => 'prospectuses/environmental-sustainability.pdf',
            ],
            [
                'code' => 'SOC',
                'name' => 'Sustainable Social Development',
                'slug' => 'sustainable-social-development',
                'icon_class' => 'bi-people-fill',
                'tagline' => 'Social safeguards, stakeholder engagement, resettlement planning, gender inclusion, and community grievance redress.',
                'overview' => 'The Sustainable Social Development Unit develops capacity in Social Impact Assessment (SIA), Resettlement Action Plans (RAP), Stakeholder Engagement Plans (SEP), gender equity, labor and working conditions, and community-centered Grievance Redress Mechanisms (GRM).',
                'objectives' => [
                    'Equip social development officers to design and implement inclusive Stakeholder Engagement Plans and Grievance Redress Mechanisms.',
                    'Build competence in land acquisition, involuntary resettlement planning (ESS5), and vulnerable group protection.',
                    'Advance gender equality, prevention of Sexual Exploitation, Abuse and Harassment (SEAH), and occupational safety standards.',
                    'Promote participatory community development and social accountability across public investment programmes.',
                ],
                'prospectus_pdf_path' => 'prospectuses/sustainable-social-development.pdf',
            ],
        ];

        foreach ($units as $unit) {
            Unit::updateOrCreate(['code' => $unit['code']], $unit);
        }

        $leaders = [
            [
                'full_name' => 'ENGR. PROFESSOR ISAAC N. ITODO',
                'titles_credentials' => 'FNSE, FAENG, NPON',
                'designation' => 'Vice-Chancellor, JOSTUM',
                'category' => 'principal_officer',
                'unit_name' => 'Office of the Vice-Chancellor',
                'bio' => 'Engr. Professor Isaac N. Itodo is the Vice-Chancellor of Joseph Sarwuan Tarka University, Makurdi (JOSTUM) and Principal Sponsor of IPESS. A Fellow of the Nigerian Society of Engineers and the Nigerian Academy of Engineering, he provides strategic university governance and institutional oversight for the World Bank SPESSE Centre of Excellence.',
                'photo_path' => 'leadership/teammember1.jpg',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'full_name' => 'PROFESSOR LAMI ANGELA NNAMONU',
                'titles_credentials' => 'FICCON, FCSN',
                'designation' => 'Centre Leader and Director, IPESS',
                'category' => 'centre_leadership',
                'unit_name' => 'IPESS Directorate',
                'bio' => 'Professor Lami Angela Nnamonu is the Centre Leader and Director of IPESS at JOSTUM. A distinguished scholar and Fellow of the Chemical Society of Nigeria and the Institute of Chartered Chemists of Nigeria, she leads strategic partnerships with the World Bank, NUC, and partner MDAs to deliver high-impact capacity building across Nigeria.',
                'photo_path' => 'leadership/teammember02.jpg',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'full_name' => 'PROFESSOR SIMON TERSOO KPELAI',
                'titles_credentials' => 'PhD',
                'designation' => 'Deputy Centre Leader, Procurement Management',
                'category' => 'deputy_leader',
                'unit_name' => 'Procurement Management',
                'bio' => 'Professor Simon Tersoo Kpelai oversees academic quality, executive training curriculum, and industry partnerships for the Procurement Management Unit at IPESS-JOSTUM, advancing transparent public procurement and supply chain standards.',
                'photo_path' => 'leadership/teammember2.jpg',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'full_name' => "PROFESSOR RUFUS SHA'ATO",
                'titles_credentials' => 'PhD',
                'designation' => 'Deputy Centre Leader, Environmental Sustainability',
                'category' => 'deputy_leader',
                'unit_name' => 'Environmental Sustainability',
                'bio' => "Professor Rufus Sha'ato leads the Environmental Sustainability Unit at IPESS-JOSTUM. His leadership anchors applied research and professional certification in Environmental Impact Assessment, pollution chemistry, climate resilience, and World Bank environmental safeguard compliance.",
                'photo_path' => 'leadership/teammember3.jpg',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'full_name' => 'PROFESSOR ADOLPHUS ANGOL NASWEM',
                'titles_credentials' => 'PhD',
                'designation' => 'Deputy Centre Leader, Sustainable Social Development',
                'category' => 'deputy_leader',
                'unit_name' => 'Sustainable Social Development',
                'bio' => 'Professor Adolphus Angol Naswem directs the Sustainable Social Development Unit at IPESS-JOSTUM, championing social safeguards, participatory stakeholder engagement, resettlement planning, and community grievance redress systems.',
                'photo_path' => 'leadership/teammember4.jpg',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'full_name' => 'DR. CHRISTOPHER OCHE ECHE',
                'titles_credentials' => 'PhD',
                'designation' => 'Deputy Director, IPESS',
                'category' => 'centre_leadership',
                'unit_name' => 'IPESS Directorate',
                'bio' => 'Dr. Christopher Oche Eche serves as Deputy Director of IPESS, coordinating operational administration, academic programme delivery, monitoring and evaluation (M&E), and inter-unit academic compliance.',
                'photo_path' => 'leadership/teammember5.jpeg',
                'display_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($leaders as $leader) {
            LeadershipProfile::updateOrCreate(['full_name' => $leader['full_name']], $leader);
        }

        $metrics = [
            ['label' => 'Trained Participants', 'metric_value' => 1053, 'suffix' => '+', 'icon_class' => 'bi-mortarboard-fill', 'display_order' => 1, 'is_active' => true],
            ['label' => 'Completed Courses', 'metric_value' => 798, 'suffix' => '+', 'icon_class' => 'bi-journal-check', 'display_order' => 2, 'is_active' => true],
            ['label' => 'Expert Faculty & Industry Advisors', 'metric_value' => 35, 'suffix' => '+', 'icon_class' => 'bi-person-workspace', 'display_order' => 3, 'is_active' => true],
            ['label' => 'Partner MDAs & Organizations', 'metric_value' => 42, 'suffix' => '+', 'icon_class' => 'bi-building-check', 'display_order' => 4, 'is_active' => true],
        ];

        foreach ($metrics as $metric) {
            ImpactMetric::updateOrCreate(['label' => $metric['label']], $metric);
        }

        $faqs = [
            [
                'category' => 'General & SPESSE',
                'question' => 'What is the aim of the World Bank SPESSE Project at IPESS-JOSTUM?',
                'answer' => 'The Sustainable Procurement, Environmental and Social Standards Enhancement (SPESSE) Project is a World Bank-supported initiative coordinated through the National Universities Commission (NUC) to establish Centres of Excellence in Nigerian universities. Its primary aim is to build sustainable institutional and human capacity in Procurement Management, Environmental Sustainability, and Social Development across both public and private sectors.',
                'display_order' => 1,
            ],
            [
                'category' => 'General & SPESSE',
                'question' => 'Who are the target beneficiaries of IPESS-JOSTUM programmes?',
                'answer' => 'IPESS programmes serve Federal and State civil servants, staff of Ministries, Departments and Agencies (MDAs), private sector practitioners, NGO and civil society officers, development consultants, university academics, fresh graduates, and qualified secondary school leavers seeking careers in PESS standards.',
                'display_order' => 2,
            ],
            [
                'category' => 'Admissions & Tracks',
                'question' => 'What is the difference between Tracks A, B, C, D, and E?',
                'answer' => 'Track A covers Short Executive Certificate Courses (2-6 weeks) for working professionals. Track B covers Advanced Certificate Courses (3-6 months) for practitioners and school leavers. Track C is the 12-month Post-Graduate Diploma (PGD). Track D comprises Professional/Academic Master\'s (MSc) and PhD degree programmes (18-36 months). Track E is the 4-year Bachelor\'s Degree (BSc) programme.',
                'display_order' => 3,
            ],
            [
                'category' => 'Transfers & Eligibility',
                'question' => 'What is the policy for 200-Level Inter-University Transfer into Track E (BSc)?',
                'answer' => 'Candidates seeking 200-level inter-university or intra-university transfer into the Track E Bachelor\'s Degree (BSc) in Procurement, Environmental, or Social Standards must possess a minimum Cumulative Grade Point Average (CGPA) of 2.00 on a 5.00 scale from a recognized university, alongside meeting the five O-Level credit requirements including English Language and Mathematics.',
                'display_order' => 4,
            ],
            [
                'category' => 'Fees & Scholarships',
                'question' => 'Are all IPESS programmes free or sponsored by the World Bank?',
                'answer' => 'Sponsorship varies transparently by academic track. Track B (Advanced Certificate) cohorts benefit from World Bank SPESSE full sponsorship grants subject to eligibility verification. Tracks A, C, and D operate under heavily subsidized SPESSE tuition or self/organization-sponsored fee schedules, with JOSTUM staff tuition waivers available through the Bursary Desk.',
                'display_order' => 5,
            ],
            [
                'category' => 'General & SPESSE',
                'question' => 'How can students or staff confidentially report a grievance or safeguard concern?',
                'answer' => 'IPESS-JOSTUM maintains an independent Safeguards and Grievance Redress Portal accessible directly from the website header. Reporters may submit Grievance Redress cases, Sexual Harassment & Misconduct reports, or Journey Management Advisories either anonymously or with contact details, and immediately receive a unique tracking token (e.g., SGM-2026-XXXXX) to monitor committee resolution.',
                'display_order' => 6,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], array_merge($faq, ['is_active' => true]));
        }
    }
}
