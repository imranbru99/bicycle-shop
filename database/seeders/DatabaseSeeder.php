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
                'phone' => '(503) 555-0523',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@spokehaven.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0523',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@spokehaven.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0523',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Spokehaven Cycles',
            'company_phone' => '(503) 555-0523',
            'company_email' => 'hello@spokehaven.example',
            'whatsapp' => '15035550523',
            'service_area' => 'Portland, NE Alberta, Sellwood & metro eastside',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'City Commuter Bike', 'sku' => 'SH-CITY', 'category' => 'retail', 'unit_cost' => 420, 'unit_price' => 899, 'stock_qty' => 8],
            ['name' => 'Bike Fit Session', 'sku' => 'SH-FIT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Seasonal Tune-Up', 'sku' => 'SH-TUNE', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Flat Repair Ticket', 'sku' => 'SH-FLAT', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'E-Bike Service Hour', 'sku' => 'SH-EB', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Chain / Cassette Kit', 'sku' => 'SUP-DRV', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Helmet Retail', 'sku' => 'RTL-HELM', 'category' => 'retail', 'unit_cost' => 32, 'unit_price' => 79, 'stock_qty' => 30],
            ['name' => 'Stand Tool Kit', 'sku' => 'EQ-TOOL', 'category' => 'equipment', 'unit_cost' => 90, 'unit_price' => 0, 'stock_qty' => 5],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Lee', 'email' => 'jordan@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97211', 'address' => '2200 NE Alberta St'],
            ['name' => 'Cam Reyes', 'email' => 'cam@eastsidecommute.example', 'phone' => '(503) 555-3310', 'company' => 'Eastside Commute Club', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97213', 'address' => '4000 NE Sandy Blvd'],
            ['name' => 'Ava Morales', 'email' => 'ops@sellwoodrides.example', 'phone' => '(503) 555-3399', 'company' => 'Sellwood Rides', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1600 SE 13th Ave'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW Couch St'],
            ['name' => 'Maya Chen', 'email' => 'maya@pnwfilms.example', 'phone' => '(503) 555-3177', 'company' => 'PNW Films', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97205', 'address' => '800 SW 10th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Bike fit — Lee', 'service_type' => 'fit', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 1, 'title' => 'Fleet tune — Eastside Commute', 'service_type' => 'tune', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 570],
            ['customer' => 2, 'title' => 'E-bike service — Sellwood Rides', 'service_type' => 'ebike', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Commuter sale — Kim', 'service_type' => 'sale', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 899, 'final_amount' => 899],
            ['customer' => 4, 'title' => 'Custom build — PNW Films', 'service_type' => 'custom', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 2100, 'final_amount' => 2100],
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
                    'notes' => 'Seeded demo job for Spokehaven ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Fit — Lee'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'fitting',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tune drop-off — Eastside Commute'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Fit Notes Make Later Service Faster',
                'excerpt' => 'Your saddle height should not be rediscovered every visit.',
                'cover' => 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Spokehaven stores fit data so tune-ups refine, not restart.",
            ],
            [
                'title' => 'Portland Rain and Drivetrain Wear',
                'excerpt' => 'Wet miles chew chains faster.',
                'cover' => 'https://images.unsplash.com/photo-1511994298241-608e28f14f3d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We call wear early on tune tickets so you can approve parts before the weekend.",
            ],
            [
                'title' => 'Transparent Repair Tickets Beat Mystery ETAs',
                'excerpt' => 'Queue honesty keeps riders planning.',
                'cover' => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?auto=format&fit=crop&w=1200&q=80',
                'body' => "Intake notes and status updates live on every ticket.",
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
            ['category' => 'issues', 'title' => 'Bike still shifting poorly after tune', 'body' => "Bring it back within the follow-up window. We recheck hanger alignment and cable tension."],
            ['category' => 'issues', 'title' => 'Unsure if e-bike issue is mechanical', 'body' => "Book e-bike service — tickets separate mechanical from system checks."],
            ['category' => 'guides', 'title' => 'Prep for a bike fit', 'body' => "1. Wear ride shoes.
2. Bring current bike.
3. Note pain points.
4. Share ride type (commute/trail)."],
            ['category' => 'guides', 'title' => 'From intake to pickup', 'body' => "Intake.
Diagnose.
Approve parts.
Service.
Test ride.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add riders.
2. Create tickets/builds.
3. Schedule fits and intakes.
4. Track parts inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: intake notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Popular cassette size shows zero', 'body' => "Reconcile open tickets holding parts. Reorder. Adjust stock_qty."],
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
