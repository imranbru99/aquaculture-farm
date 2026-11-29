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
                'phone' => '(207) 555-0159',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tidebasinaqua.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(207) 555-0159',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@tidebasinaqua.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(207) 555-0159',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tidebasin Aquaculture',
            'company_phone' => '(207) 555-0159',
            'company_email' => 'hello@tidebasinaqua.example',
            'whatsapp' => '12075550159',
            'service_area' => 'Portland, South Portland, Brunswick, Freeport & coastal Maine kitchens',
            'tax_rate' => '5.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Trout Harvest (lb)', 'sku' => 'AQ-TROUT', 'category' => 'produce', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 200],
            ['name' => 'Tilapia Harvest (lb)', 'sku' => 'AQ-TIL', 'category' => 'produce', 'unit_cost' => 3, 'unit_price' => 9, 'stock_qty' => 250],
            ['name' => 'Restaurant Ice Pack', 'sku' => 'AQ-ICE', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 40, 'stock_qty' => 999],
            ['name' => 'Market Pound Mix', 'sku' => 'AQ-MKT', 'category' => 'produce', 'unit_cost' => 5, 'unit_price' => 14, 'stock_qty' => 120],
            ['name' => 'Feed Bag (40 lb)', 'sku' => 'SUP-FEED', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'DO Meter Kit (day)', 'sku' => 'EQ-DO', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 8],
            ['name' => 'Water QC Service', 'sku' => 'SVC-WQC', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'System Tour Seat', 'sku' => 'SVC-TOUR', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Cole', 'email' => 'hannah@example.com', 'phone' => '(207) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'ME', 'zip' => '04101', 'address' => '100 Commercial St'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@harborplate.com', 'phone' => '(207) 555-3310', 'company' => 'Harbor Plate', 'city' => 'Portland', 'state' => 'ME', 'zip' => '04101', 'address' => '50 Market St'],
            ['name' => 'Lena Ortiz', 'email' => 'ops@brunswickfish.org', 'phone' => '(207) 555-3399', 'company' => 'Brunswick Fish Market', 'city' => 'Brunswick', 'state' => 'ME', 'zip' => '04011', 'address' => '200 Maine St'],
            ['name' => 'Priya Nair', 'email' => 'priya.nair@example.com', 'phone' => '(207) 555-3188', 'company' => null, 'city' => 'Freeport', 'state' => 'ME', 'zip' => '04032', 'address' => '90 Main St'],
            ['name' => 'Eli Navarro', 'email' => 'eli@southportlandkitchen.com', 'phone' => '(207) 555-3177', 'company' => 'South Portland Kitchen', 'city' => 'South Portland', 'state' => 'ME', 'zip' => '04106', 'address' => '400 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Trout harvest — Harbor Plate weekly', 'service_type' => 'trout', 'status' => 'scheduled', 'sq_ft' => 80, 'quoted_amount' => 2400],
            ['customer' => 1, 'title' => 'Tilapia grow-out — market mix', 'service_type' => 'tilapia', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Restaurant harvest — South Portland', 'service_type' => 'restaurant', 'status' => 'quoted', 'sq_ft' => 60, 'quoted_amount' => 1680],
            ['customer' => 3, 'title' => 'Market lot — Brunswick Fish', 'service_type' => 'market', 'status' => 'completed', 'sq_ft' => 90, 'quoted_amount' => 1260, 'final_amount' => 1240],
            ['customer' => 4, 'title' => 'Water QC — partner RAS room', 'service_type' => 'water_qc', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 260, 'final_amount' => 250],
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
                    'notes' => 'Seeded demo job for Tidebasin ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2) : 0,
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
            ['title' => 'Harvest ice pack — Harbor Plate'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'harvest',
                'starts_at' => now()->addDays(1)->setTime(6, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'DO check — partner room'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'water_qc',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Dissolved Oxygen Before the Menu Board',
                'excerpt' => 'Fish quality fails quietly before DO alarms scream.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tidebasin logs morning and evening DO so harvest windows stay honest.",
            ],
            [
                'title' => 'Feed Schedules Buyers Can Trust',
                'excerpt' => 'Overfeeding muddies water; underfeeding delays plates.',
                'cover' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Feed days are tied to tank jobs so grades match what kitchens reserved.",
            ],
            [
                'title' => 'Keeping Market Pounds Separate',
                'excerpt' => 'One tank cannot serve two promises.',
                'cover' => 'https://images.unsplash.com/photo-1498654200943-1088dd4438ae?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP holds keep restaurant harvests from being sold at the stand.",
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
            ['category' => 'issues', 'title' => 'DO dip before restaurant harvest', 'body' => "1. Increase aeration.
2. Pause feeding if needed.
3. Recheck DO.
4. Delay harvest and notify the kitchen."],
            ['category' => 'issues', 'title' => 'Market lot short on tilapia', 'body' => "Check restaurant holds, offer trout substitute if approved, and adjust inventory."],
            ['category' => 'guides', 'title' => 'Buyer receiving checklist', 'body' => "1. Verify species and pounds.
2. Confirm ice and temperature.
3. Match lot codes to invoice.
4. Report quality same day."],
            ['category' => 'guides', 'title' => 'From tank to iced delivery', 'body' => "Feed.
Water QC.
Grade.
Harvest.
Ice.
Deliver."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a tank-cycle job.
3. Schedule harvests and QC.
4. Track feed and meters.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cycles, inventory, invoices, scheduling.
Staff: harvest and packing records."],
            ['category' => 'troubleshoot', 'title' => 'Harvest lbs show zero but tanks are stocked', 'body' => "Release open-job holds. Recount after grading. Check market reservations."],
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
