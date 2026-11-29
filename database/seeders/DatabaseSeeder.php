<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(919) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brightwillowkids.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@brightwillowkids.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightwillow Kids Dental',
            'company_phone' => '(919) 555-0142',
            'company_email' => 'hello@brightwillowkids.example',
            'whatsapp' => '19195550142',
            'service_area' => 'Raleigh, Cary, Durham, Chapel Hill & the Triangle',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'First Visit Exam', 'sku' => 'PD-EXAM', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Pediatric Hygiene Visit', 'sku' => 'PD-HYG', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Sealant — Per Tooth', 'sku' => 'PD-SEAL', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Fluoride Varnish', 'sku' => 'PD-FLR', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 32, 'stock_qty' => 999],
            ['name' => 'Kids Soft Prophy Paste Box', 'sku' => 'SUP-PRO', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Sealant Kit Refill', 'sku' => 'SUP-SEAL', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 22],
            ['name' => 'Fluoride Varnish Unit Dose', 'sku' => 'SUP-FLR', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 180],
            ['name' => 'Behavior Coaching Add-On', 'sku' => 'PD-BEH', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 40, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Thompson', 'email' => 'ava@example.com', 'phone' => '(919) 555-3301', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27609', 'address' => '2100 Fairview Rd'],
            ['name' => 'Noah Patel', 'email' => 'noah@caryfamilies.org', 'phone' => '(919) 555-3310', 'company' => 'Cary Families Co-op', 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '100 Kildaire Farm'],
            ['name' => 'Mia Ortiz', 'email' => 'ops@durhamschools.example', 'phone' => '(919) 555-3399', 'company' => 'Durham Schools Wellness', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27701', 'address' => '511 Cleveland St'],
            ['name' => 'Liam Brooks', 'email' => 'liam.brooks@example.com', 'phone' => '(919) 555-3188', 'company' => null, 'city' => 'Chapel Hill', 'state' => 'NC', 'zip' => '27514', 'address' => '200 E Franklin'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@oakandpine.org', 'phone' => '(919) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27615', 'address' => '5400 Six Forks'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'First visit — Thompson twins', 'service_type' => 'first_visit', 'status' => 'scheduled', 'sq_ft' => 45, 'quoted_amount' => 190],
            ['customer' => 1, 'title' => 'Sealant block — Cary Co-op', 'service_type' => 'sealant', 'status' => 'in_progress', 'sq_ft' => 90, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Hygiene recall — Durham Wellness', 'service_type' => 'hygiene', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 170],
            ['customer' => 3, 'title' => 'Interceptive guidance — Brooks', 'service_type' => 'interceptive', 'status' => 'completed', 'sq_ft' => 30, 'quoted_amount' => 120, 'final_amount' => 120],
            ['customer' => 4, 'title' => 'Emergency triage — Nguyen trauma', 'service_type' => 'emergency', 'status' => 'invoiced', 'sq_ft' => 35, 'quoted_amount' => 145, 'final_amount' => 145],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Brightwillow ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'First visit — Ava Thompson'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'exam',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sealants — Cary Families Co-op'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'sealant',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When Should Kids See a Dentist?',
                'excerpt' => 'First visits are about trust as much as teeth.',
                'cover' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brightwillow schedules first exams around eruption readiness and parental questions — not a scare-based timeline.",
            ],
            [
                'title' => 'Sealants Before Sports Season',
                'excerpt' => 'Molars take the hits from snacks and sidelines.',
                'cover' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log sealants by tooth so coaches and parents know protection is already in place.",
            ],
            [
                'title' => 'Recall Timing That Matches Growth',
                'excerpt' => 'Generic six-month blasts miss eruption windows.',
                'cover' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our ERP recalls follow hygiene risk and eruption charts for Triangle families.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Child refuses to open for exam', 'body' => "1. Use tell-show-do.
2. Offer a practice ride in the chair.
3. Shorten the visit goals.
4. Reschedule with behavior coaching notes."],
            ['category' => 'issues', 'title' => 'Sealant chip after sticky snacks', 'body' => "Return for a check; we re-seal if isolation and bonding allow, and update the tooth log."],
            ['category' => 'guides', 'title' => 'First-week home care after a kids visit', 'body' => "1. Soft brushing.
2. Follow varnish wait times.
3. Log snack changes.
4. Book the recall window."],
            ['category' => 'guides', 'title' => 'From first visit to steady recalls', 'body' => "Exam.
Hygiene plan.
Sealants if indicated.
Recall on chart.
Invoice + home sheet."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/guardians.
2. Create visit jobs.
3. Schedule chairs.
4. Track sealant kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: chair-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Sealant kit qty zero but boxes in closet', 'body' => "Adjust stock after physical count. Return unused kits from open jobs. Re-link SKUs to sealant visits."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
