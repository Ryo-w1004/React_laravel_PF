<?php

namespace Database\Seeders;
use App\Models\Assignment;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //ダミー現場
        $siteA = Site::create([
            'name' => 'ままま株式会社',
            'address' => '神奈川県川崎市木月5-3-2',
        ]);
        $siteB = Site::create([
            'name' => 'ぽぽぽ本舗電柱2L-c',
            'address' => '山梨県白根町5-3-2',
        ]);

        //ダミー隊員
        $guard1 = User::factory()->create([
            'name' => '清水',
            'email' => 'info2@example.com',
            'role' => 'guard'
        ]);

        $guard2 = User::factory()->create([
            'name' => '前田',
            'email' => 'info3@example.com',
            'role' => 'guard'
        ]);

        $guard3 = User::factory()->create([
            'name' => '小杉',
            'email' => 'info4@example.com',
            'role' => 'guard'
        ]);

        $guard4 = User::factory()->create([
            'name' => '山崎',
            'email' => 'info5@example.com',
            'role' => 'guard'
        ]);

        //ダミー管制
        $admin = User::factory()->create([
            'name' => '井上',
            'email' => 'test6@example.com',
            'role' => 'admin'
        ]);

        //配置
        Assignment::create([
            'site_id'    => $siteA->id,
            'user_id'    => $guard1->id,
            'leader'     => true,
            'work_day'   => today(),
            'start_time' => '08:00',
            'end_time'   => '17:00',
        ]);
        Assignment::create([
            'site_id'    => $siteA->id,
            'user_id'    => $guard2->id,
            'leader'     => false,
            'work_day'   => today(),
            'start_time' => '08:00',
            'end_time'   => '17:00',
        ]);
        Assignment::create([
            'site_id'    => $siteA->id,
            'user_id'    => $guard3->id,
            'leader'     => false,
            'work_day'   => today(),
            'start_time' => '08:00',
            'end_time'   => '17:00',
        ]);
        Assignment::create([
            'site_id'    => $siteB->id,
            'user_id'    => $guard4->id,
            'leader'     => true,
            'work_day'   => today(),
            'start_time' => '22:00',
            'end_time'   => '5:00',
        ]);
    }
}
