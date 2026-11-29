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
                'phone' => '(512) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenpathlearning.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tutors@lumenpathlearning.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenpath Learning Studio',
            'company_phone' => '(512) 555-0142',
            'company_email' => 'hello@lumenpathlearning.example',
            'whatsapp' => '15125550142',
            'service_area' => 'Austin, Round Rock, Cedar Park, Pflugerville & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tutoring Session (60m)', 'sku' => 'SN-SESS', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'IEP Goal Mapping Consult', 'sku' => 'SN-IEP', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Parent Coaching Hour', 'sku' => 'SN-PARENT', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Sensory Tool Kit', 'sku' => 'SUP-SENS', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 40],
            ['name' => 'Visual Schedule Pack', 'sku' => 'SUP-VIS', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 80],
            ['name' => 'Manipulative Loaner Set', 'sku' => 'EQ-MAN', 'category' => 'equipment', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Progress Note Pack', 'sku' => 'DOC-NOTE', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Homework Planner Bundle', 'sku' => 'SUP-PLAN', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 55],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Ellison', 'email' => 'nora@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 South Congress Ave'],
            ['name' => 'Dev Patel', 'email' => 'dev@roundrockisd.example', 'phone' => '(512) 555-3310', 'company' => 'Round Rock Family Support', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '221 East Main St'],
            ['name' => 'Camila Ortiz', 'email' => 'ops@cedarparkparents.org', 'phone' => '(512) 555-3399', 'company' => 'Cedar Park Parents Network', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '450 Cypress Creek Rd'],
            ['name' => 'Jonah Blake', 'email' => 'jonah.blake@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Pflugerville', 'state' => 'TX', 'zip' => '78660', 'address' => '100 East Pecan St'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@austinsped.org', 'phone' => '(512) 555-3177', 'company' => 'Austin SPED Allies', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '2200 South 1st St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'IEP tutoring — Ellison reading goals', 'service_type' => 'iep', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 1140],
            ['customer' => 1, 'title' => 'Math confidence — Round Rock referral', 'service_type' => 'math', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 950],
            ['customer' => 2, 'title' => 'Homework support — Cedar Park', 'service_type' => 'homework', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 760],
            ['customer' => 3, 'title' => 'Parent coaching — Blake family', 'service_type' => 'parent', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 440, 'final_amount' => 420],
            ['customer' => 4, 'title' => 'School notes — Rahman case', 'service_type' => 'school', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 280, 'final_amount' => 280],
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
                    'notes' => 'Seeded demo job for Lumenpath ERP.',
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
            ['title' => 'Consult — Nora Ellison IEP map'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Session — Round Rock math block'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Turning IEP Goals Into Weekly Session Targets',
                'excerpt' => 'Accommodations need translation, not hope.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenpath maps goal language into measurable session outcomes families can track.",
            ],
            [
                'title' => 'Why Sensory Breaks Belong in Tutoring Plans',
                'excerpt' => 'Attention is a resource, not a character flaw.',
                'cover' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule recovery moments so learning sticks instead of crashing mid-worksheet.",
            ],
            [
                'title' => 'Sharing Progress Without Overwhelming Teachers',
                'excerpt' => 'Short notes beat novel-length emails.',
                'cover' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Collaboration packs give case managers the essentials without inbox flood.",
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
            ['category' => 'issues', 'title' => 'Homework still melts down after tutoring', 'body' => "1. Review the start ritual in the homework pack.
2. Shorten the first work chunk.
3. Confirm sensory tools are available.
4. Book a parent coaching check-in."],
            ['category' => 'issues', 'title' => 'School goals and tutoring goals diverge', 'body' => "Bring the latest IEP/504 pages to the next consult. We realign targets before adding new skills."],
            ['category' => 'guides', 'title' => 'Family prep for first Lumenpath consult', 'body' => "1. Bring IEP or 504 summary.
2. List top classroom friction points.
3. Note sensory preferences.
4. Arrive with recent work samples."],
            ['category' => 'guides', 'title' => 'From intake to steady sessions', 'body' => "Consult.
Goal map.
Session block.
Progress note.
School share (optional).
Review."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners/families.
2. Create a tutoring case.
3. Schedule sessions.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Manipulative kit still checked out', 'body' => "Return gear on completed cases. Adjust stock after count. Close open equipment holds."],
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
