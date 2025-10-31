<?php

// 名前空間の宣言
declare(strict_types=1);

// 名前空間のインポート
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // Userモデルをインポート
use Illuminate\Support\Facades\Hash; // Hashファサードをインポート

// UserSeederクラス
class UserSeeder extends Seeder
{
    /**
     * データベースのシードを実行する
     */
    public function run(): void
    {
        // 特定のユーザーを作成または更新
        User::updateOrCreate(
            ['email' => 'nguyendutai10011999@gmail.com'],
            [
                'name' => 'Nguyen Du Tai',
                'nickname' => 'Taikun',
                'email_verified_at' => now(),
                'password' => Hash::make('password'), // パスワードをハッシュ化
            ]
        );

        User::updateOrCreate(
            ['email' => 'thuytai10010812@gmail.com'],
            [
                'name' => 'Thuy Tai',
                'nickname' => 'ThuyThuy',
                'email_verified_at' => now(),
                'password' => Hash::make('password'), // パスワードをハッシュ化
            ]
        );

        // 追加のランダムユーザーを18人作成
        // 既に存在する可能性のあるメールアドレスとの衝突を避けるために、
        // こちらもupdateOrCreateを使用するか、factory内でユニークなメールを保証する必要があります。
        // 簡単のため、ここではUser::factory()->count(18)->create(); のままにしておきますが、
        // 大量データや本番に近い環境では見直しを推奨します。
        User::factory()->count(18)->create();
    }
} 