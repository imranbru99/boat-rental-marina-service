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
                'phone' => '(410) 555-0714',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@keelhavenmarina.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(410) 555-0714',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dock@keelhavenmarina.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(410) 555-0714',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keelhaven Marina',
            'company_phone' => '(410) 555-0714',
            'company_email' => 'hello@keelhavenmarina.example',
            'whatsapp' => '14105550714',
            'service_area' => 'Annapolis, Eastport, Broad Creek & central Chesapeake',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Seasonal Slip Monthly', 'sku' => 'MR-SLIP', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Transient Night', 'sku' => 'MR-TRAN', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Day Boat Rental', 'sku' => 'MR-RENT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 349, 'stock_qty' => 999],
            ['name' => 'Haul-Out Lift', 'sku' => 'MR-HAUL', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 425, 'stock_qty' => 999],
            ['name' => 'Winter Storage Month', 'sku' => 'MR-WIN', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Fender Pair Retail', 'sku' => 'SUP-FND', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 30],
            ['name' => 'Dock Line Set', 'sku' => 'SUP-LINE', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 40],
            ['name' => 'Fuel Ticket Credit', 'sku' => 'MR-FUEL', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Greg Holman', 'email' => 'greg@example.com', 'phone' => '(410) 555-8401', 'company' => null, 'city' => 'Annapolis', 'state' => 'MD', 'zip' => '21403', 'address' => '800 Second St'],
            ['name' => 'Nora Bell', 'email' => 'nora@eastportyacht.example', 'phone' => '(410) 555-8410', 'company' => 'Eastport Yacht Club Friends', 'city' => 'Annapolis', 'state' => 'MD', 'zip' => '21403', 'address' => '1 Chesapeake Ave'],
            ['name' => 'Pete Lang', 'email' => 'ops@broadcreekboat.org', 'phone' => '(410) 555-8499', 'company' => 'Broad Creek Boat Co', 'city' => 'Arnold', 'state' => 'MD', 'zip' => '21012', 'address' => '1200 Ritchie Hwy'],
            ['name' => 'Iris Cho', 'email' => 'iris.cho@example.com', 'phone' => '(410) 555-8488', 'company' => null, 'city' => 'Edgewater', 'state' => 'MD', 'zip' => '21037', 'address' => '100 Mayo Rd'],
            ['name' => 'Sam Ortiz', 'email' => 'sam@chesapeakecruise.example', 'phone' => '(410) 555-8477', 'company' => 'Chesapeake Cruise Desk', 'city' => 'Annapolis', 'state' => 'MD', 'zip' => '21401', 'address' => '100 Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Seasonal slip — Holman 32ft', 'service_type' => 'slip', 'status' => 'scheduled', 'sq_ft' => 32, 'quoted_amount' => 520],
            ['customer' => 1, 'title' => 'Day rental — Eastport friends', 'service_type' => 'rental', 'status' => 'in_progress', 'sq_ft' => 26, 'quoted_amount' => 349],
            ['customer' => 2, 'title' => 'Haul-out — Broad Creek Boat Co', 'service_type' => 'haul', 'status' => 'quoted', 'sq_ft' => 38, 'quoted_amount' => 425],
            ['customer' => 3, 'title' => 'Transient — Cho weekend', 'service_type' => 'transient', 'status' => 'completed', 'sq_ft' => 28, 'quoted_amount' => 190, 'final_amount' => 185],
            ['customer' => 4, 'title' => 'Winter storage — Chesapeake Cruise', 'service_type' => 'winter', 'status' => 'invoiced', 'sq_ft' => 42, 'quoted_amount' => 275, 'final_amount' => 275],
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
                    'notes' => 'Seeded demo job for Keelhaven ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Slip walkthrough — Greg Holman'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Rental briefing — Eastport friends'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'briefing',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Slip Assignments Belong on the Lease',
                'excerpt' => 'Dock maps beat hallway rumors.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Keelhaven stores finger pier and utility notes on every seasonal lease.",
            ],
            [
                'title' => 'Rental Briefings Before Cast-Off',
                'excerpt' => 'Safety kits are not optional theater.',
                'cover' => 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log checkout checks and return windows on the charter job.",
            ],
            [
                'title' => 'Haul-Out Days Need Crane Time Locked',
                'excerpt' => 'Yard chaos starts with open calendars.',
                'cover' => 'https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lift slots and parts share one work order before the travelift moves.",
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
            ['category' => 'issues', 'title' => 'Boat returns late with low fuel', 'body' => "1. Note return time.
2. Ticket fuel top-off.
3. Apply late fee per rental agreement.
4. Update the charter job."],
            ['category' => 'issues', 'title' => 'Power pedestal offline on slip', 'body' => "Dispatch dockhand, log outage, and move temporary shore power if needed."],
            ['category' => 'guides', 'title' => 'Prep for day-boat rental', 'body' => "1. Bring licenses and IDs.
2. Review weather window.
3. Arrive 30 minutes early.
4. Confirm passenger count."],
            ['category' => 'guides', 'title' => 'From slip inquiry to launch', 'body' => "Tour.
Lease or rental.
Assignment.
Briefing.
Launch.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create slip/rental jobs.
3. Schedule briefings and haul-outs.
4. Track fenders and lines.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: slips, inventory, invoices, scheduling.
Staff: dock status and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Slip count disagrees with dock map', 'body' => "Reconcile leased vs vacant fingers, clear holds, and recount transient reservations."],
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
