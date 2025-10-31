<?php

// 名前空間の宣言
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Log;

// ProfileControllerクラス
class ProfileController extends Controller
{
    /**
     * プロフィール編集フォームを表示します。
     *
     * @return \Illuminate\View\View
     */
    public function edit(): View
    {
        try {
            // profile.editビューに認証済みユーザーを渡す
            return view('profile.edit', [
                'user' => Auth::user(),
            ]);
        } catch (\Exception $e) {
            // エラーログを記録
            Log::error('Error displaying profile edit form: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'exception' => $e
            ]);
            // 例外を再スローし、Laravelのデフォルトハンドラに処理させる
            throw $e;
        }
    }

    /**
     * ユーザーのプロフィール情報を更新します。
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        // 認証済みユーザーを取得
        $user = Auth::user();

        // バリデーションルール (LaravelがValidationExceptionを処理)
        $validated = $request->validate([
            'nickname' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'hobby' => ['required', 'string', 'max:255'],
            'favorite_food' => ['required', 'string', 'max:255'],
            'dream' => ['required', 'string', 'max:1000'], // dreamは長文を許容
            'avatar' => ['image', 'mimes:jpeg,png,jpg,gif,webp,avif', 'max:5120'], // 最大5MB
            'current_password' => ['nullable', 'string', 'required_with:password', new MatchOldPassword],
            'password' => ['nullable', 'confirmed', Password::min(8)->sometimes()], // 新しいパスワードが入力された場合のみバリデーション
        ]);

        try {
            // ユーザー情報を更新 (パスワードとアバター以外)
            $user->fill([
                'nickname' => $validated['nickname'],
                'date_of_birth' => $validated['date_of_birth'],
                'hobby' => $validated['hobby'],
                'favorite_food' => $validated['favorite_food'],
                'dream' => $validated['dream'],
            ]);

            // パスワードが入力された場合、パスワードを更新
            if (!empty($validated['password'])) {
                // $validated['current_password'] は required_with:password と MatchOldPassword ルールで既に検証されている
                $user->password = Hash::make($validated['password']);
            }

            // アバター画像がアップロードされた場合
            if ($request->hasFile('avatar')) {
                // 古いアバターを削除 (存在する場合)
                if ($user->avatar_path) {
                    Storage::disk('public')->delete($user->avatar_path);
                }
                // 新しいアバターを保存 (storage/app/public/avatars)
                $path = $request->file('avatar')->store('avatars', 'public');
                $user->avatar_path = $path;
            }

            // メールアドレスが変更された場合、メール認証ステータスをリセット
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            // ユーザー情報を保存
            $user->save();

            // プロフィール編集ページにリダイレクトし、成功メッセージを表示
            return redirect()->route('profile.edit')->with('status', 'Profile updated successfully!');

        } catch (\Exception $e) {
            // エラーログを記録
            Log::error('Error updating profile: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'validated_data' => $validated,
                'exception' => $e
            ]);

            // プロフィール編集ページにリダイレクトし、エラーメッセージを表示
            return redirect()->route('profile.edit')->with('error', 'Profile update failed. Please try again.');
        }
    }
}
