<?php

namespace Database\Seeders;

use App\Models\AsetLumpsum;
use App\Models\BudgetOperasional;
use App\Models\BudgetRealisasi;
use App\Models\BudgetRequest;
use App\Models\MbpRequest;
use App\Models\PmDocumentation;
use App\Models\Site;
use App\Models\SpecialTeam;
use App\Models\TroubleTicket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Check if dummy data already exists
        if (AsetLumpsum::count() > 0 || TroubleTicket::count() > 0 || MbpRequest::count() > 0) {
            $this->command->warn('⚠️  Dummy data already exists! Skipping...');
            $this->command->info('To re-seed, please run: php artisan migrate:fresh --seed');
            $this->command->info('Or clear data manually with: php artisan tinker --execute="DB::statement(\'SET FOREIGN_KEY_CHECKS=0\'); DB::table(\'aset_lumpsum\')->delete(); DB::table(\'trouble_tickets\')->delete(); DB::table(\'mbp_requests\')->delete(); DB::statement(\'SET FOREIGN_KEY_CHECKS=1\');"');
            return;
        }

        $this->command->info('Starting comprehensive dummy data seeding...');

        // Create additional users if needed
        $this->createUsers();

        // Create Sites
        $this->command->info('Creating Sites...');
        $sites = Site::factory()->count(50)->create();
        $activeSites = Site::factory()->active()->count(30)->create();

        // Assign PIC Engineers to some sites
        $engineers = User::engineers()->get();
        if ($engineers->count() > 0) {
            $activeSites->each(function ($site) use ($engineers) {
                $site->update([
                    'pic_engineer_id' => $engineers->random()->id,
                ]);
            });
        }

        // Create Aset Lumpsum
        $this->command->info('Creating Aset Lumpsum...');
        AsetLumpsum::factory()->count(150)->create();
        AsetLumpsum::factory()->baik()->count(50)->create();
        AsetLumpsum::factory()->rusak()->count(20)->create();

        // Create Special Teams
        $this->command->info('Creating Special Teams...');
        SpecialTeam::factory()->active()->count(15)->create();
        SpecialTeam::factory()->civil()->count(5)->create();
        SpecialTeam::factory()->elektrik()->count(5)->create();
        SpecialTeam::factory()->mekanikal()->count(5)->create();

        // Create Trouble Tickets
        $this->command->info('Creating Trouble Tickets...');
        TroubleTicket::factory()->count(100)->create();
        TroubleTicket::factory()->open()->count(20)->create();
        TroubleTicket::factory()->assigned()->count(15)->create();
        TroubleTicket::factory()->inProgress()->count(25)->create();
        TroubleTicket::factory()->closed()->count(40)->create();

        // Create Budget Operasional
        $this->command->info('Creating Budget Operasional...');
        BudgetOperasional::factory()->count(50)->create();
        BudgetOperasional::factory()->partiallyUsed()->count(30)->create();
        BudgetOperasional::factory()->pm()->count(20)->create();

        // Create Budget Realisasi
        $this->command->info('Creating Budget Realisasi...');
        BudgetRealisasi::factory()->count(200)->create();
        BudgetRealisasi::factory()->bbm()->count(50)->create();
        BudgetRealisasi::factory()->material()->count(40)->create();

        // Create Budget Requests
        $this->command->info('Creating Budget Requests...');
        BudgetRequest::factory()->count(80)->create();
        BudgetRequest::factory()->forTroubleTicket()->pending()->count(15)->create();
        BudgetRequest::factory()->forTroubleTicket()->approved()->count(20)->create();
        BudgetRequest::factory()->forTroubleTicket()->rejected()->count(10)->create();
        BudgetRequest::factory()->forAsetLumpsum()->approved()->count(15)->create();

        // Create MBP Requests
        $this->command->info('Creating MBP Requests...');
        MbpRequest::factory()->count(60)->create();
        MbpRequest::factory()->submitted()->count(10)->create();
        MbpRequest::factory()->assigned()->count(15)->create();
        MbpRequest::factory()->onProgress()->count(10)->create();
        MbpRequest::factory()->completed()->count(25)->create();

        // Create PM Documentation
        $this->command->info('Creating PM Documentation...');
        PmDocumentation::factory()->count(120)->create();
        PmDocumentation::factory()->foto()->count(50)->create();
        PmDocumentation::factory()->video()->count(20)->create();
        PmDocumentation::factory()->document()->count(30)->create();

        $this->command->info('✅ Comprehensive dummy data created successfully!');
        $this->printSummary();
    }

    private function createUsers(): void
    {
        $this->command->info('Checking and creating users if needed...');

        // Create admin if not exists
        if (!User::where('email', 'admin@towerbts.com')->exists()) {
            User::create([
                'name' => 'Admin Utama',
                'email' => 'admin@towerbts.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'no_hp' => '081234567890',
                'area_kerja' => 'Jakarta Pusat',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Ensure we have enough engineers
        $engineerCount = User::engineers()->count();
        if ($engineerCount < 20) {
            $needed = 20 - $engineerCount;
            $this->command->info("Creating {$needed} additional engineers...");

            User::factory()->count($needed)->create([
                'role' => 'engineer',
                'is_active' => true,
            ]);
        }

        // Ensure we have RSS users
        $rssCount = User::rss()->count();
        if ($rssCount < 5) {
            $needed = 5 - $rssCount;
            $this->command->info("Creating {$needed} RSS users...");

            User::factory()->count($needed)->create([
                'role' => 'rss',
                'is_active' => true,
            ]);
        }

        // Ensure we have HD RSS users
        $hdRssCount = User::hdRss()->count();
        if ($hdRssCount < 2) {
            $needed = 2 - $hdRssCount;
            $this->command->info("Creating {$needed} HD RSS users...");

            User::factory()->count($needed)->create([
                'role' => 'hd_rss',
                'is_active' => true,
            ]);
        }

        // Ensure we have Manager Operasional
        $managerCount = User::managerOperasional()->count();
        if ($managerCount < 2) {
            $needed = 2 - $managerCount;
            $this->command->info("Creating {$needed} Manager Operasional users...");

            User::factory()->count($needed)->create([
                'role' => 'manager_operasional_rss',
                'is_active' => true,
            ]);
        }

        // Create some mitra users
        $mitraCount = User::where('role', 'mitra')->count();
        if ($mitraCount < 10) {
            $needed = 10 - $mitraCount;
            $this->command->info("Creating {$needed} Mitra users...");

            for ($i = 0; $i < $needed; $i++) {
                User::factory()->create([
                    'role' => 'mitra',
                    'is_active' => true,
                    'company_name' => fake()->company(),
                    'contract_number' => 'CONTRACT-' . fake()->unique()->numerify('####'),
                    'contract_start' => fake()->dateTimeBetween('-1 year', 'now'),
                    'contract_end' => fake()->dateTimeBetween('now', '+2 years'),
                ]);
            }
        }
    }

    private function printSummary(): void
    {
        $this->command->info('');
        $this->command->info('=== Data Summary ===');
        $this->command->table(
            ['Model', 'Count'],
            [
                ['Users', User::count()],
                ['- Engineers', User::engineers()->count()],
                ['- RSS', User::rss()->count()],
                ['- HD RSS', User::hdRss()->count()],
                ['- Manager', User::managerOperasional()->count()],
                ['- Mitra', User::where('role', 'mitra')->count()],
                ['Sites', Site::count()],
                ['- Active Sites', Site::active()->count()],
                ['Aset Lumpsum', AsetLumpsum::count()],
                ['Special Teams', SpecialTeam::count()],
                ['Trouble Tickets', TroubleTicket::count()],
                ['- Open', TroubleTicket::open()->count()],
                ['- In Progress', TroubleTicket::inProgress()->count()],
                ['- Closed', TroubleTicket::closed()->count()],
                ['Budget Operasional', BudgetOperasional::count()],
                ['Budget Realisasi', BudgetRealisasi::count()],
                ['Budget Requests', BudgetRequest::count()],
                ['MBP Requests', MbpRequest::count()],
                ['PM Documentation', PmDocumentation::count()],
            ]
        );
        $this->command->info('');
        $this->command->info('=== Login Credentials ===');
        $this->command->info('Email: admin@towerbts.com');
        $this->command->info('Password: admin123');
    }
}
