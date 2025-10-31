<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Issue;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IssueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ユーザーIDが1のユーザー向けに20件のissueを作成します。
        Issue::factory(20)->create([
            'user_id' => 1,
        ]);

        // ユーザーIDが2から20の範囲でランダムに30件のissueを作成します。
        $userIds = User::whereBetween('id', [2, 20])->pluck('id');

        if ($userIds->isEmpty()) {
            // ユーザーID 2-20 が存在しない場合のフォールバックとして、
            // user_id = 1 を使用するか、エラーをログに記録するか、新しいユーザーを作成することができます。
            // ここでは、簡略化のためにuser_id=1を使用します。
            // あるいは、UserSeederが先に実行されることを期待します。
            $this->command->warn('Users with ID 2-20 not found. Creating issues for user_id=1 instead for the remaining 30 issues.');
            Issue::factory(30)->create([
                'user_id' => 1, 
            ]);
        } else {
            for ($i = 0; $i < 30; $i++) {
                Issue::factory()->create([
                    'user_id' => $userIds->random(),
                ]);
            }
        }
    }
}
