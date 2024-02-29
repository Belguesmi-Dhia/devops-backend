<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call(RoleSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(SuperAdminSeeder::class);
        $this->call(DiplomaSeeders::class);
        $this->call(SubjectSeeders::class);
        $this->call(ChapterSeeders::class);
        $this->call(QuestionSeeders::class);
        $this->call(AnnaleSeeder::class);
        $this->call(OfficialDateSeeder::class);
        $this->call(PcgSeeder::class);
        $this->call(RecurringThemeSeeder::class);
        $this->call(StudentSeeder::class);
        $this->call(NewsSeeder::class);
        $this->call(SheetSeeder::class);
        $this->call(SubscriptionStripeSeeder::class);
    }
}
