<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MatchOldPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     * // 検証ルールを実行します。
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // valueが現在のユーザーのハッシュ化されたパスワードと一致するかどうかを確認します。
        if (!Hash::check($value, Auth::user()->password)) {
            // 一致しない場合、検証失敗メッセージを返します。
            $fail('The :attribute does not match your current password.');
        }
    }
}
