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
                'phone' => '(512) 555-0140',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northbeamcontractors.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0140',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@northbeamcontractors.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0140',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northbeam Contractors',
            'company_phone' => '(512) 555-0140',
            'company_email' => 'hello@northbeamcontractors.example',
            'whatsapp' => '15125550140',
            'service_area' => 'Austin, Round Rock, Cedar Park & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'GC Project Management Day', 'sku' => 'GC-PM-DAY', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Site Supervisor Day', 'sku' => 'GC-SUP-DAY', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 850, 'stock_qty' => 999],
            ['name' => 'Permit Package Fee', 'sku' => 'GC-PERMIT', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Temporary Fence Panel (wk)', 'sku' => 'EQ-FENCE', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 40],
            ['name' => 'Jobsite Dumpster (wk)', 'sku' => 'EQ-DUMP', 'category' => 'equipment', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 12],
            ['name' => 'Safety / PPE Kit', 'sku' => 'SUP-PPE', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 30],
            ['name' => 'Lumber Staging Pallet', 'sku' => 'MAT-LUM', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Closeout Binder Pack', 'sku' => 'DOC-CLOSE', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Marsh', 'email' => 'elena@example.com', 'phone' => '(512) 555-4101', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Lamar Blvd'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@hillcountryhomes.example', 'phone' => '(512) 555-4110', 'company' => 'Hill Country Homes', 'city' => 'Dripping Springs', 'state' => 'TX', 'zip' => '78620', 'address' => '220 Mercer St'],
            ['name' => 'Priya Shah', 'email' => 'ops@laketravispm.example', 'phone' => '(512) 555-4199', 'company' => 'Lake Travis PM', 'city' => 'Lakeway', 'state' => 'TX', 'zip' => '78734', 'address' => '100 Lakeway Dr'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(512) 555-4188', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '301 E Main St'],
            ['name' => 'Ava Chen', 'email' => 'ava@cedarparkliving.example', 'phone' => '(512) 555-4177', 'company' => 'Cedar Park Living', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '450 Cypress Creek Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'South Lamar addition — kitchen + suite', 'service_type' => 'addition', 'status' => 'scheduled', 'sq_ft' => 820, 'quoted_amount' => 186000],
            ['customer' => 1, 'title' => 'Hill Country ground-up — 4 bed', 'service_type' => 'ground_up', 'status' => 'in_progress', 'sq_ft' => 2800, 'quoted_amount' => 740000],
            ['customer' => 2, 'title' => 'Lakeway renovation GC — finishes', 'service_type' => 'renovation_gc', 'status' => 'quoted', 'sq_ft' => 1600, 'quoted_amount' => 210000],
            ['customer' => 3, 'title' => 'Round Rock precon + permit set', 'service_type' => 'precon', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 12500, 'final_amount' => 12200],
            ['customer' => 4, 'title' => 'Cedar Park punch / closeout', 'service_type' => 'punch', 'status' => 'invoiced', 'sq_ft' => 2400, 'quoted_amount' => 9800, 'final_amount' => 9600],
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
                    'notes' => 'Seeded demo job for Northbeam ERP.',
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
            ['title' => 'Site walk — Marsh addition'],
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
            ['title' => 'Draw review — Hill Country Homes'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'draw',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Build a Critical Path Before Dirt Moves',
                'excerpt' => 'Trade windows beat optimistic calendars.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northbeam publishes foundation, framing, MEP, and finish windows before mobilization so owners can plan around real milestones.",
            ],
            [
                'title' => 'Change Orders Without the Argument',
                'excerpt' => 'Price deltas before crews start the work.',
                'cover' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We write scope changes as POs on the job record — approved before hammers, not after.",
            ],
            [
                'title' => 'What Belongs in an Austin GC Closeout Packet',
                'excerpt' => 'Punch, warranties, and lien waivers in one binder.',
                'cover' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Closeout is not a handshake. Northbeam delivers punch lists, warranty contacts, and clean draw history.",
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
            ['category' => 'issues', 'title' => 'Inspection failed — framing hold', 'body' => "1. Capture inspector notes on the job.
2. Schedule correction crew.
3. Rebook inspection.
4. Shift dependent trades."],
            ['category' => 'issues', 'title' => 'Material backorder on windows', 'body' => "Update lead times, propose alternate SKUs, adjust finish schedule, notify owner same day."],
            ['category' => 'guides', 'title' => 'Owner prep before groundbreaking', 'body' => "1. Finalize selections within allowances.
2. Confirm access and dumpster placement.
3. Review draw schedule.
4. Share HOA contacts."],
            ['category' => 'guides', 'title' => 'From precon to first draw', 'body' => "Precon budget.
Contract.
Permit submittal.
Mobilization.
First inspection."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a build job.
3. Schedule walks and inspections.
4. Track materials and POs.
5. Invoice draws and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Job shows zero materials but site has lumber', 'body' => "Adjust stock after physical count. Return unused pallets to inventory. Re-link SKUs to the job."],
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
