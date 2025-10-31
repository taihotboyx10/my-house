<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Issue extends Model
{
    use HasFactory;

    /**
     * モデルの代入可能な属性。
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'issue_title',
        'issue_detail',
        'solution',
        'selected_solution',
        'user_id',
        'resolved_at',
    ];

    /**
     * 属性のキャスト。
     *
     * @var array<string, string>
     */
    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    /**
     * この問題を作成したユーザーを取得します。
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
