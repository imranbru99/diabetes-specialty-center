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
                'phone' => '(216) 555-0984',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@glucentradm.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(216) 555-0984',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@glucentradm.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(216) 555-0984',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Glucentra Diabetes Specialty Center',
            'company_phone' => '(216) 555-0984',
            'company_email' => 'hello@glucentradm.example',
            'whatsapp' => '12165550984',
            'service_area' => 'Cleveland, Akron, Parma & Northeast Ohio',
            'tax_rate' => '8',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Diabetes Consult', 'sku' => 'GC-CON', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 310, 'stock_qty' => 999],
            ['name' => 'CGM Onboarding', 'sku' => 'GC-CGM', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Insulin Pump Program', 'sku' => 'GC-PMP', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Type 1 / Type 2 Pathway', 'sku' => 'GC-PTH', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Diabetes Education (DSME)', 'sku' => 'GC-EDU', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'CGM Review Clinic', 'sku' => 'GC-REV', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'CGM Sensor Starter Kit', 'sku' => 'GC-SSK', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Pump Infusion Set Pack', 'sku' => 'GC-ISP', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 70],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Natalie Brooks', 'email' => 'natalie@example.com', 'phone' => '(216) 555-8601', 'company' => null, 'city' => 'Cleveland', 'state' => 'OH', 'zip' => '44195', 'address' => '9500 Euclid Ave'],
            ['name' => 'Derek Kim', 'email' => 'derek@akrondm.example', 'phone' => '(330) 555-8610', 'company' => 'Akron Diabetes Partners', 'city' => 'Akron', 'state' => 'OH', 'zip' => '44308', 'address' => '1 Park West Blvd'],
            ['name' => 'Fatima Rahman', 'email' => 'ops@parmacgm.org', 'phone' => '(440) 555-8699', 'company' => 'Parma CGM Network', 'city' => 'Parma', 'state' => 'OH', 'zip' => '44129', 'address' => '7007 Powers Blvd'],
            ['name' => 'Lucas Meyer', 'email' => 'lucas.meyer@example.com', 'phone' => '(216) 555-4188', 'company' => null, 'city' => 'Lakewood', 'state' => 'OH', 'zip' => '44107', 'address' => '14519 Detroit Ave'],
            ['name' => 'Iris Chen', 'email' => 'iris@neohiodm.example', 'phone' => '(216) 555-4177', 'company' => 'NE Ohio Diabetes Group', 'city' => 'Cleveland', 'state' => 'OH', 'zip' => '44115', 'address' => '200 Public Square'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'CGM onboarding — Brooks', 'service_type' => 'cgm', 'status' => 'scheduled', 'sq_ft' => 60, 'quoted_amount' => 240],
            ['customer' => 1, 'title' => 'Consult — Akron Diabetes', 'service_type' => 'consult', 'status' => 'in_progress', 'sq_ft' => 45, 'quoted_amount' => 310],
            ['customer' => 2, 'title' => 'Pump program — Parma CGM', 'service_type' => 'pump', 'status' => 'quoted', 'sq_ft' => 90, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'DSME — Meyer', 'service_type' => 'dsme', 'status' => 'completed', 'sq_ft' => 60, 'quoted_amount' => 160, 'final_amount' => 160],
            ['customer' => 4, 'title' => 'CGM review — NE Ohio DM', 'service_type' => 'review', 'status' => 'invoiced', 'sq_ft' => 30, 'quoted_amount' => 145, 'final_amount' => 145],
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
                    'notes' => 'Seeded demo job for Glucentra ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8/100), 2) : 0,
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
            ['title' => 'CGM start — Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'cgm',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'DSME — Meyer'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'education',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why CGM Start Notes Belong on One Board',
                'excerpt' => 'Lost lots delay training.',
                'cover' => 'https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Glucentra stores sensor starts on the device job.",
            ],
            [
                'title' => 'Pump Basals Without Scattered PDFs',
                'excerpt' => 'Profiles need one file.',
                'cover' => 'https://images.unsplash.com/photo-1498557850523-fd3d11862cc4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish set-change windows beside invoices.",
            ],
            [
                'title' => 'DSME Modules Families Can Follow',
                'excerpt' => 'Curriculum needs shared checklists.',
                'cover' => 'https://images.unsplash.com/photo-1498654077810-1f9cf1c4a7d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Education slots attach modules next to claims.",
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
            ['category' => 'issues', 'title' => 'CGM sensor starter kit stock zero', 'body' => "1. Pause same-day starts.
2. Confirm open onboardings holding kits.
3. Restock after count.
4. Adjust inventory."],
            ['category' => 'issues', 'title' => 'Pump infusion set pack low', 'body' => "Check open pump visits. Restock after count. Note on supply board."],
            ['category' => 'guides', 'title' => 'First diabetes consult checklist', 'body' => "1. Bring meter/CGM downloads.
2. List medications and doses.
3. Note hypo history.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From consult to CGM review', 'body' => "Referral.
Consult.
CGM/pump.
DSME.
Review clinic.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create diabetes cases.
3. Schedule CGM/pump/DSME.
4. Track sensors and sets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'CGM start double-booked', 'body' => "Check appointment board for overlapping rooms. Move non-urgent starts."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
