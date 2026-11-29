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
                'phone' => '(713) 555-0963',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgelinetrauma.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-0963',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@ridgelinetrauma.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-0963',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgeline Trauma Center',
            'company_phone' => '(713) 555-0963',
            'company_email' => 'hello@ridgelinetrauma.example',
            'whatsapp' => '17135550963',
            'service_area' => 'Houston, Sugar Land, The Woodlands & Greater Gulf Coast',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Trauma Activation', 'sku' => 'RL-ACT', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 8500, 'stock_qty' => 999],
            ['name' => 'Emergency Laparotomy Pathway', 'sku' => 'RL-LAP', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 22000, 'stock_qty' => 999],
            ['name' => 'Orthopedic Trauma Fixation', 'sku' => 'RL-ORT', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 16500, 'stock_qty' => 999],
            ['name' => 'Neurotrauma Observation', 'sku' => 'RL-NEU', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 7200, 'stock_qty' => 999],
            ['name' => 'ICU Step-Down Board', 'sku' => 'RL-ICU', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 4800, 'stock_qty' => 999],
            ['name' => 'Rehab Handoff Clinic', 'sku' => 'RL-REH', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Massive Transfusion Pack', 'sku' => 'RL-MTP', 'category' => 'supplies', 'unit_cost' => 220, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Trauma Implant Kit', 'sku' => 'RL-IMP', 'category' => 'supplies', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 28],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Derek Walsh', 'email' => 'derek@example.com', 'phone' => '(713) 555-7501', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77030', 'address' => '2200 Cambridge St'],
            ['name' => 'Anita Ruiz', 'email' => 'ops@gulfems.example', 'phone' => '(713) 555-7510', 'company' => 'Gulf Coast EMS Collective', 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77478', 'address' => '1600 Highway 6'],
            ['name' => 'Omar Hassan', 'email' => 'omar@woodlandsed.org', 'phone' => '(281) 555-7599', 'company' => 'Woodlands ED Network', 'city' => 'The Woodlands', 'state' => 'TX', 'zip' => '77380', 'address' => '17200 I-45'],
            ['name' => 'Claire Nguyen', 'email' => 'claire.nguyen@example.com', 'phone' => '(832) 555-4188', 'company' => null, 'city' => 'Katy', 'state' => 'TX', 'zip' => '77494', 'address' => '2400 Pin Oak Rd'],
            ['name' => 'Ben Torres', 'email' => 'ben@bayouortho.example', 'phone' => '(713) 555-4177', 'company' => 'Bayou Ortho Partners', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77098', 'address' => '4100 Bellaire Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Activation — Walsh', 'service_type' => 'activation', 'status' => 'in_progress', 'sq_ft' => 25, 'quoted_amount' => 8500],
            ['customer' => 1, 'title' => 'Laparotomy — Gulf EMS', 'service_type' => 'lap', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 22000],
            ['customer' => 2, 'title' => 'Ortho fixation — Woodlands ED', 'service_type' => 'ortho', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 16500],
            ['customer' => 3, 'title' => 'Neuro observation — Nguyen', 'service_type' => 'neuro', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 7200, 'final_amount' => 7200],
            ['customer' => 4, 'title' => 'Rehab handoff — Bayou Ortho', 'service_type' => 'rehab', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 520],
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
                    'notes' => 'Seeded demo job for Ridgeline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Rehab handoff — Bayou Ortho'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'handoff',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[4]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Ortho follow-up — Woodlands ED'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'followup',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Activation Boards EMS Can Actually Trust',
                'excerpt' => 'Bay ETAs need one case file.',
                'cover' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgeline stores activation clocks on the trauma job before the bay opens.",
            ],
            [
                'title' => 'OR Holds Without Radio Silence',
                'excerpt' => 'Laparotomy windows need published ETAs.',
                'cover' => 'https://images.unsplash.com/photo-1580281657527-47f249e8f5eb?auto=format&fit=crop&w=1200&q=80',
                'body' => "We put OR holds beside the invoice so partners are not guessing.",
            ],
            [
                'title' => 'Rehab Handoffs That Survive Discharge Day',
                'excerpt' => 'Destinations need shared boards.',
                'cover' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rehab slots store facility ETAs next to the claim file.",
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
            ['category' => 'issues', 'title' => 'OR hold later than transfer ETA', 'body' => "1. Pause bay assignment.
2. Confirm OR readiness.
3. Offer alternate pathway.
4. Note on trauma case."],
            ['category' => 'issues', 'title' => 'MTP pack stock low', 'body' => "Check open activations still holding packs. Restock after count. Adjust inventory."],
            ['category' => 'guides', 'title' => 'First trauma transfer checklist', 'body' => "1. Confirm activation level.
2. Share ETA and vitals.
3. Note blood products given.
4. List known allergies."],
            ['category' => 'guides', 'title' => 'From activation to rehab handoff', 'body' => "Activation.
Bay.
OR/ICU.
Step-down.
Rehab handoff.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/partners.
2. Create trauma cases.
3. Schedule follow-ups/rehab.
4. Track MTP and implant kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Rehab handoff double-booked', 'body' => "Check appointment board for overlapping rehab windows. Move non-urgent visits."],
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
