<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\Membership;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\Setting;
use App\Models\CmsSetting;
use App\Models\WorkoutCategory;
use App\Models\Exercise;
use App\Models\DietCategory;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Branch
        $branch = Branch::create([
            'name' => 'Sentix Gym - Downtown Branch',
            'email' => 'downtown@sentixgym.com',
            'phone' => '+1 (555) 019-2834',
            'address' => '123 Health Ave, Suite 100, Metropolis',
            'status' => 'active',
        ]);

        // 2. Create Roles & Permissions
        $roles = [
            'Super Admin',
            'Admin',
            'Manager',
            'Receptionist',
            'Trainer',
            'Accountant',
            'Branch Manager',
            'Member'
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $permissions = [
            'view_dashboard',
            'manage_branches',
            'manage_members',
            'manage_trainers',
            'manage_memberships',
            'manage_payments',
            'manage_workouts',
            'manage_diets',
            'manage_equipment',
            'manage_leads',
            'manage_blogs',
            'manage_cms',
            'manage_settings',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Assign all permissions to Super Admin role
        $superAdminRole = Role::findByName('Super Admin');
        $superAdminRole->givePermissionTo($permissions);

        // Assign subset permissions to Trainer role
        $trainerRole = Role::findByName('Trainer');
        $trainerRole->givePermissionTo([
            'view_dashboard',
            'manage_workouts',
            'manage_diets',
            'manage_members',
        ]);

        // Assign subset permissions to Member role
        $memberRole = Role::findByName('Member');
        $memberRole->givePermissionTo([
            'view_dashboard',
        ]);

        // 3. Create Default Users & Profiles
        // A. Super Admin User
        $adminUser = User::create([
            'name' => 'System Admin',
            'email' => 'admin@gymcrm.com',
            'password' => bcrypt('password'),
            'branch_id' => $branch->id,
            'status' => 'active',
        ]);
        $adminUser->assignRole('Super Admin');

        // B. Trainer User
        $trainerUser = User::create([
            'name' => 'Alex Rivera',
            'email' => 'trainer@gymcrm.com',
            'password' => bcrypt('password'),
            'branch_id' => $branch->id,
            'status' => 'active',
        ]);
        $trainerUser->assignRole('Trainer');

        Trainer::create([
            'user_id' => $trainerUser->id,
            'salary' => 45000.00,
            'commission_percent' => 12.50,
            'specialization' => 'Strength & Conditioning, Bodybuilding',
            'working_hours' => [
                'start_time' => '06:00 AM',
                'end_time' => '02:00 PM',
                'off_days' => ['Sunday']
            ],
            'rating' => 4.90,
        ]);

        // C. Member User
        $memberUser = User::create([
            'name' => 'John Doe',
            'email' => 'member@gymcrm.com',
            'password' => bcrypt('password'),
            'branch_id' => $branch->id,
            'status' => 'active',
        ]);
        $memberUser->assignRole('Member');

        Member::create([
            'user_id' => $memberUser->id,
            'branch_id' => $branch->id,
            'member_code' => 'MEM-00001',
            'photo' => null,
            'id_proof' => null,
            'dob' => '1995-08-15',
            'gender' => 'Male',
            'blood_group' => 'O+',
            'emergency_contact' => [
                'name' => 'Jane Doe',
                'relation' => 'Spouse',
                'phone' => '+1 (555) 098-7654'
            ],
            'height' => 180.00,
            'weight' => 82.50,
            'bmi' => 25.46,
            'medical_details' => 'Mild pollen allergies. No orthopedic restrictions.',
            'goals' => 'Fat loss, increase muscle definition, improve core endurance.',
            'status' => 'active',
        ]);

        // 4. Create Memberships / Plans
        $memberships = [
            [
                'name' => 'Daily Walk-in Pass',
                'duration_type' => 'daily',
                'duration_count' => 1,
                'price' => 150.00,
                'gst_percent' => 18.00,
                'benefits' => 'Single day gym entry, standard equipment locker access.',
                'freeze_rules' => ['allow_freeze' => false],
                'cancellation_rules' => ['allow_refund' => false]
            ],
            [
                'name' => 'Monthly Standard Plan',
                'duration_type' => 'monthly',
                'duration_count' => 1,
                'price' => 1999.00,
                'gst_percent' => 18.00,
                'benefits' => 'Full floor access, steam room access, group HIIT training.',
                'freeze_rules' => ['allow_freeze' => true, 'max_days' => 5],
                'cancellation_rules' => ['allow_refund' => true, 'penalty' => 200]
            ],
            [
                'name' => 'Quarterly Fit Plan',
                'duration_type' => 'monthly',
                'duration_count' => 3,
                'price' => 4999.00,
                'gst_percent' => 18.00,
                'benefits' => 'Full floor access, locker, steam, 2 personal trainer advice logs.',
                'freeze_rules' => ['allow_freeze' => true, 'max_days' => 15],
                'cancellation_rules' => ['allow_refund' => true, 'penalty' => 500]
            ],
            [
                'name' => 'Yearly Premium Club',
                'duration_type' => 'yearly',
                'duration_count' => 1,
                'price' => 14999.00,
                'gst_percent' => 18.00,
                'benefits' => 'VIP Lounge, full floor access, guest pass (once monthly), customized nutrition plan.',
                'freeze_rules' => ['allow_freeze' => true, 'max_days' => 45],
                'cancellation_rules' => ['allow_refund' => true, 'penalty' => 1000]
            ]
        ];

        foreach ($memberships as $mShip) {
            Membership::create($mShip);
        }

        // 5. Create General Settings
        $settings = [
            'gym_name' => 'Sentix Gym & Fitness Center',
            'gym_email' => 'support@sentixgym.com',
            'gym_phone' => '+1 (555) 000-1122',
            'currency' => 'INR',
            'currency_symbol' => '₹',
            'timezone' => 'Asia/Kolkata',
            'tax_number' => '27AAAAA1111A1Z1', // GSTIN
            'tax_percentage' => '18',
            'theme_style' => 'light',
            'maintenance_mode' => 'false',
        ];

        foreach ($settings as $k => $v) {
            Setting::setVal($k, $v);
        }

        // 6. Create CMS Settings
        $cmsSettings = [
            'hero_title' => 'Transform Your Mind, Body, and Life',
            'hero_subtitle' => 'Join the ultimate fitness destination. Professional trainers, customized plans, and state-of-the-art facilities.',
            'hero_cta_text' => 'Get Started Today',
            'primary_color' => '#2563EB',
            'secondary_color' => '#0F172A',
            'success_color' => '#22C55E',
            'danger_color' => '#EF4444',
            'warning_color' => '#F59E0B',
            'info_color' => '#06B6D4',
            'bg_color' => '#F8FAFC',
            'testimonials' => [
                [
                    'name' => 'Sarah Connor',
                    'quote' => 'This gym completely restructured my fitness routine. The trainers are highly professional and supportive.',
                    'role' => 'Member since 2024'
                ],
                [
                    'name' => 'Marcus Wright',
                    'quote' => 'The mobile app workout plans and automatic QR check-in are seamless! Strongly recommend the Yearly plan.',
                    'role' => 'Member since 2025'
                ]
            ],
            'faq_list' => [
                [
                    'q' => 'Can I freeze my membership plan?',
                    'a' => 'Yes, Monthly plans allow up to 5 days freeze, and Yearly plans allow up to 45 days of freeze.'
                ],
                [
                    'q' => 'Is personal training included in standard memberships?',
                    'a' => 'Standard plans include access to floor trainers. Dedicated 1-on-1 personal trainers can be hired separately.'
                ]
            ],
            'about_content' => 'Sentix Gym is dedicated to giving you an elite fitness journey. With over 10 years of experience, our certified trainers and premium equipment keep you motivated to crush your limits.',
        ];

        foreach ($cmsSettings as $k => $v) {
            CmsSetting::setVal($k, $v);
        }

        // 7. Create Workout Categories & Exercises
        $workoutCats = [
            'Strength Training' => ['Bench Press', 'Squats', 'Deadlifts', 'Overhead Press', 'Bicep Curls'],
            'Cardiovascular' => ['Treadmill Run', 'Stationary Cycling', 'Rowing Machine', 'Jumping Jacks'],
            'Core & Flexibility' => ['Plank hold', 'Russian twists', 'Crunches', 'Cobra stretch']
        ];

        foreach ($workoutCats as $catName => $exList) {
            $cat = WorkoutCategory::create([
                'name' => $catName,
                'slug' => str($catName)->slug(),
            ]);

            foreach ($exList as $exName) {
                Exercise::create([
                    'workout_category_id' => $cat->id,
                    'name' => $exName,
                    'description' => "Standard form guidance for $exName. Perform 3-4 sets of 10-12 repetitions.",
                    'difficulty' => 'medium',
                ]);
            }
        }

        // 8. Diet Categories
        $dietCats = ['Muscle Building (Bulking)', 'Fat Loss (Cutting)', 'Balanced Diet', 'Keto / Low-Carb'];
        foreach ($dietCats as $dName) {
            DietCategory::create([
                'name' => $dName,
                'slug' => str($dName)->slug(),
            ]);
        }
    }
}
