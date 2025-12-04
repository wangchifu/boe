<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(UsersTableSeeder::class);
        $this->call(UploadsTableSeeder::class);
        //$this->call(PostsTableSeeder::class);
        //$this->call(PostSchoolTableSeeder::class);
        //$this->call(UserPowerTableSeeder::class);

        if (!Schema::hasTable('schools')) {
            Eloquent::unguard();
            $path = 'database/seeds/school.sql';
            DB::unprepared(file_get_contents($path));
            $this->command->info('School table seeded!');
        }
    }
}
