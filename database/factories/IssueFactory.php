<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Issue>
 */
class IssueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // モデルのデフォルト状態を定義します。
        return [
            'issue_title' => $this->faker->sentence,
            'issue_detail' => $this->faker->paragraph(3),
            // 50%の確率でnullを許容する
            'solution' => $this->faker->optional(0.5)->paragraph(2),
            'selected_solution' => $this->faker->optional(0.7)->paragraph(2), // 70%の確率でnull、選択された解決策はさらに稀であるべき
            // User::inRandomOrder()->first()->id を使ってランダムなユーザーIDを取得するか、特定のロジックで設定します。
            // Seederで明示的に設定するため、ここではコメントアウトまたはデフォルト値を設定します。
            // 'user_id' => User::factory(), // もしUserがなければ作成する
            'resolved_at' => $this->faker->optional(0.3)->dateTimeThisYear(), // 30%の確率で解決済み
        ];
    }
}
