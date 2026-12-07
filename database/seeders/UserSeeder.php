<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $procUnit = Unit::where('code', 'PROC')->first();
        $envUnit = Unit::where('code', 'ENV')->first();
        $socUnit = Unit::where('code', 'SOC')->first();

        $password = Hash::make('Password@123');

        $users = [
            [
                'name' => 'IPESS Super Administrator',
                'email' => 'admin@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 522',
                'role' => 'super_admin',
                'staff_or_matric_no' => 'JOSTUM/IPESS/ADM/001',
                'unit_id' => null,
            ],
            [
                'name' => 'Prof. Lami Angela Nnamonu',
                'email' => 'director@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 501',
                'role' => 'management',
                'staff_or_matric_no' => 'JOSTUM/IPESS/DIR/001',
                'unit_id' => null,
            ],
            [
                'name' => 'Admissions & Registry Officer',
                'email' => 'admissions@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 502',
                'role' => 'admissions',
                'staff_or_matric_no' => 'JOSTUM/IPESS/REG/001',
                'unit_id' => null,
            ],
            [
                'name' => 'Prof. Simon Tersoo Kpelai (Procurement Coord.)',
                'email' => 'procurement.coord@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 503',
                'role' => 'unit_coordinator',
                'staff_or_matric_no' => 'JOSTUM/IPESS/PROC/001',
                'unit_id' => $procUnit?->id,
            ],
            [
                'name' => "Prof. Rufus Sha'ato (Environmental Coord.)",
                'email' => 'environment.coord@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 504',
                'role' => 'unit_coordinator',
                'staff_or_matric_no' => 'JOSTUM/IPESS/ENV/001',
                'unit_id' => $envUnit?->id,
            ],
            [
                'name' => 'Prof. Adolphus Angol Naswem (Social Dev. Coord.)',
                'email' => 'social.coord@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 505',
                'role' => 'unit_coordinator',
                'staff_or_matric_no' => 'JOSTUM/IPESS/SOC/001',
                'unit_id' => $socUnit?->id,
            ],
            [
                'name' => 'IPESS Bursary & Finance Officer',
                'email' => 'bursary@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 506',
                'role' => 'bursary',
                'staff_or_matric_no' => 'JOSTUM/IPESS/BUR/001',
                'unit_id' => null,
            ],
            [
                'name' => 'Safeguards & Grievance Desk Officer',
                'email' => 'safeguards@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 507',
                'role' => 'safeguards',
                'staff_or_matric_no' => 'JOSTUM/IPESS/SGM/001',
                'unit_id' => null,
            ],
            [
                'name' => 'Media & Communications Editor',
                'email' => 'media@cipessfuam.edu.ng',
                'phone' => '+234 8066 321 508',
                'role' => 'media_editor',
                'staff_or_matric_no' => 'JOSTUM/IPESS/MED/001',
                'unit_id' => null,
            ],
            [
                'name' => 'Amina Yusuf Ibrahim',
                'email' => 'applicant@cipessfuam.edu.ng',
                'phone' => '+234 8034 112 890',
                'role' => 'applicant',
                'staff_or_matric_no' => null,
                'unit_id' => null,
            ],
            [
                'name' => 'Terna David Orngu',
                'email' => 'student@cipessfuam.edu.ng',
                'phone' => '+234 8055 774 210',
                'role' => 'student',
                'staff_or_matric_no' => 'IPESS/JOSTUM/2026/PROC/001',
                'unit_id' => $procUnit?->id,
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                array_merge($u, [
                    'password' => $password,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
