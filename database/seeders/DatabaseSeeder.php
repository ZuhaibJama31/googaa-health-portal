<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Program, Appointment, HealthMetric, WellnessScore, Invoice};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admins / Staff ────────────────────────────────────
        $admin = User::create([
            'name'      => 'Dr. Admin',
            'email'     => 'admin@googaahealth.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'phone'     => '+33 1 23 45 67 89',
            'is_active' => true,
        ]);

        $staff = collect([
            ['name'=>'Dr. Abe Okonkwo',  'email'=>'abe@googaahealth.com'],
            ['name'=>'Dr. Levi Strauss', 'email'=>'levi@googaahealth.com'],
            ['name'=>'Dr. Chen Wei',     'email'=>'chen@googaahealth.com'],
            ['name'=>'Instructor Nora',  'email'=>'nora@googaahealth.com'],
            ['name'=>'Coach Ray Mensah', 'email'=>'ray@googaahealth.com'],
        ])->map(fn($s) => User::create([
            ...$s,
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => true,
        ]));

        // ── Programs ──────────────────────────────────────────
        $programs = collect([
            ['name'=>'Weight Management 12-Week','category'=>'nutrition','duration_weeks'=>12,'max_clients'=>20,'price'=>480,'description'=>'A holistic 12-week programme combining personalised nutrition coaching, exercise planning, and weekly check-ins to help you reach and maintain a healthy weight.'],
            ['name'=>'Sports Recovery Programme','category'=>'physiotherapy','duration_weeks'=>8,'max_clients'=>15,'price'=>360,'description'=>'Eight-week physiotherapy-led recovery programme for active individuals dealing with injuries or chronic pain. Includes assessment, guided sessions, and home exercises.'],
            ['name'=>'Mindfulness & Stress Relief','category'=>'mental','duration_weeks'=>6,'max_clients'=>12,'price'=>240,'description'=>'Six-week guided programme covering mindfulness, breathing techniques, cognitive reframing, and sleep improvement to reduce stress and build mental resilience.'],
            ['name'=>'Senior Wellness Programme','category'=>'general','duration_weeks'=>10,'max_clients'=>10,'price'=>350,'description'=>'Tailored 10-week programme for adults 60+ focusing on gentle movement, balance, nutrition, and social wellbeing.'],
            ['name'=>'Cardio & Fitness Kickstart','category'=>'cardio','duration_weeks'=>8,'max_clients'=>18,'price'=>320,'description'=>'Eight-week cardiovascular fitness programme with coach Ray. Designed for all levels, from complete beginners to those looking to push their limits.'],
            ['name'=>'Yoga & Flexibility','category'=>'yoga','duration_weeks'=>8,'max_clients'=>15,'price'=>280,'description'=>'Eight-week yoga programme led by Instructor Nora, suitable for all levels. Focus on flexibility, core strength, breathing, and mental clarity.'],
        ])->map(fn($p) => Program::create([...$p, 'is_active'=>true]));

        // ── Clients ───────────────────────────────────────────
        $clientData = [
            ['name'=>'Sophie Martin',    'email'=>'sophie@example.com',   'dob'=>'1988-04-12','gender'=>'female'],
            ['name'=>'James Osei',       'email'=>'james@example.com',    'dob'=>'1975-11-23','gender'=>'male'],
            ['name'=>'Amira Khalil',     'email'=>'amira@example.com',    'dob'=>'1992-07-08','gender'=>'female'],
            ['name'=>'Leo Vance',        'email'=>'leo@example.com',      'dob'=>'1980-02-14','gender'=>'male'],
            ['name'=>'Clara Dupont',     'email'=>'clara@example.com',    'dob'=>'1995-09-30','gender'=>'female'],
            ['name'=>'Fatou Diallo',     'email'=>'fatou@example.com',    'dob'=>'1990-06-17','gender'=>'female'],
            ['name'=>'Marco Rossi',      'email'=>'marco@example.com',    'dob'=>'1983-12-05','gender'=>'male'],
            ['name'=>'Yuki Tanaka',      'email'=>'yuki@example.com',     'dob'=>'1997-03-21','gender'=>'female'],
            ['name'=>'Ibrahim Al-Amin',  'email'=>'ibrahim@example.com',  'dob'=>'1969-08-09','gender'=>'male'],
            ['name'=>'Priya Sharma',     'email'=>'priya@example.com',    'dob'=>'1986-01-28','gender'=>'female'],
        ];

        $clients = collect($clientData)->map(fn($c) => User::create([
            'name'          => $c['name'],
            'email'         => $c['email'],
            'password'      => Hash::make('password'),
            'role'          => 'client',
            'date_of_birth' => $c['dob'],
            'gender'        => $c['gender'],
            'phone'         => '+33 6 '.rand(10,99).' '.rand(10,99).' '.rand(10,99).' '.rand(10,99),
            'is_active'     => true,
            'created_at'    => now()->subDays(rand(10,180)),
        ]));

        // Demo login client
        $demoClient = User::create([
            'name'      => 'Sophie Martin',
            'email'     => 'client@googaahealth.com',
            'password'  => Hash::make('password'),
            'role'      => 'client',
            'is_active' => true,
            'date_of_birth' => '1988-04-12',
            'gender'    => 'female',
            'phone'     => '+33 6 12 34 56 78',
        ]);
        $clients->push($demoClient);

        // ── Enrol clients in programs ─────────────────────────
        foreach ($clients as $i => $client) {
            $prog = $programs[$i % $programs->count()];
            $client->programs()->attach($prog->id, [
                'status'       => 'active',
                'start_date'   => now()->subWeeks(rand(1,8)),
                'progress_pct' => rand(20, 90),
            ]);
        }

        // ── Appointments ──────────────────────────────────────
        $types = ['Nutrition consult','Yoga session','Mental wellness','Physiotherapy','Cardio assessment','Check-in call','Group session'];
        $statuses = ['confirmed','confirmed','confirmed','completed','pending'];

        foreach ($clients as $client) {
            $practitioner = $staff->random();
            // Past appointments
            for ($p = 0; $p < rand(3,8); $p++) {
                Appointment::create([
                    'client_id'        => $client->id,
                    'practitioner_id'  => $staff->random()->id,
                    'type'             => $types[array_rand($types)],
                    'scheduled_at'     => now()->subDays(rand(1,60))->setHour(rand(9,17))->setMinute([0,15,30,45][rand(0,3)]),
                    'duration_minutes' => [30,45,60,60,90][rand(0,4)],
                    'status'           => 'completed',
                ]);
            }
            // Upcoming appointments
            for ($u = 0; $u < rand(1,3); $u++) {
                Appointment::create([
                    'client_id'        => $client->id,
                    'practitioner_id'  => $practitioner->id,
                    'type'             => $types[array_rand($types)],
                    'scheduled_at'     => now()->addDays(rand(1,30))->setHour(rand(9,17))->setMinute([0,30][rand(0,1)]),
                    'duration_minutes' => 60,
                    'status'           => $statuses[array_rand($statuses)],
                ]);
            }
        }

        // ── Health metrics (for demo client) ─────────────────
        $weight = 75.0;
        for ($d = 30; $d >= 0; $d -= 3) {
            $weight -= rand(0, 4) / 10;
            $h = 170;
            $bmi = round($weight / (($h/100) ** 2), 1);
            HealthMetric::create([
                'client_id'      => $demoClient->id,
                'recorded_at'    => now()->subDays($d),
                'weight_kg'      => round($weight, 1),
                'height_cm'      => $h,
                'bmi'            => $bmi,
                'blood_pressure' => rand(115,125).'/'.rand(74,82),
                'resting_hr'     => rand(60,70),
                'sleep_hours'    => rand(60,85)/10,
                'energy_level'   => rand(6,9),
                'mood_score'     => rand(6,9),
                'notes'          => ['Feeling great','Slight fatigue','Post-workout','Rested well','Busy day'][rand(0,4)],
            ]);
        }

        // ── Wellness scores ───────────────────────────────────
        for ($w = 8; $w >= 0; $w--) {
            WellnessScore::create([
                'client_id'  => $demoClient->id,
                'week_of'    => now()->subWeeks($w)->startOfWeek(),
                'nutrition'  => rand(70,90),
                'activity'   => rand(55,80),
                'sleep'      => rand(50,75),
                'mental'     => rand(65,85),
                'overall'    => rand(62,82),
            ]);
        }

        // ── Invoices ──────────────────────────────────────────
        $invoiceStatuses = ['paid','paid','paid','sent','overdue'];
        foreach ($clients->take(8) as $i => $client) {
            $status  = $invoiceStatuses[$i % count($invoiceStatuses)];
            $issued  = now()->subDays(rand(10,60));
            Invoice::create([
                'client_id'      => $client->id,
                'invoice_number' => 'GH-'.now()->format('Y').'-'.str_pad($i+1,4,'0',STR_PAD_LEFT),
                'amount'         => $programs[$i % $programs->count()]->price,
                'status'         => $status,
                'issued_at'      => $issued,
                'due_at'         => $issued->copy()->addDays(30),
                'paid_at'        => $status === 'paid' ? $issued->copy()->addDays(rand(1,20)) : null,
                'payment_method' => $status === 'paid' ? ['card','bank_transfer','cash'][rand(0,2)] : null,
            ]);
        }

        $this->command->info('✓ Seeded: admins, staff, programs, clients, appointments, health metrics, wellness scores, invoices');
        $this->command->info('');
        $this->command->info('  Admin login:  admin@googaahealth.com / password');
        $this->command->info('  Client login: client@googaahealth.com / password');
    }
}
