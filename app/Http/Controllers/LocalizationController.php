<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class LocalizationController extends Controller
{
    /**
     * アプリケーションのロケールを設定します。
     *
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setLocale(string $locale): RedirectResponse
    {
        try {
            // 利用可能なロケールのリストを config/app.php から取得
            $availableLocales = config('app.available_locales', []);

            // 指定されたロケールが利用可能かチェック
            if (array_key_exists($locale, $availableLocales)) {
                // セッションにロケールを保存
                Session::put('locale', $locale);
                // アプリケーションのロケールを即座に設定 (オプション、ミドルウェアでも処理されるため)
                // App::setLocale($locale);
                Log::info("Locale set to: {$locale}");
            } else {
                // 無効なロケールが指定された場合、デフォルトまたはフォールバックロケールを使用することを検討
                // ここでは何もしないか、エラーメッセージをフラッシュすることも可能
                Log::warning("Attempted to set an invalid locale: {$locale}");
            }
        } catch (\Exception $e) {
            // エラーログを記録
            Log::error("Error setting locale: " . $e->getMessage(), [
                'locale' => $locale,
                'exception' => $e
            ]);
            // エラーが発生した場合でも、前のページにリダイレクトする方がユーザーフレンドリーかもしれません。
            // return redirect()->back()->with('error', 'Failed to set language.'); // エラーメッセージ付きでリダイレクトする場合
        }

        // 前のページにリダイレクト
        return redirect()->back();
    }
}
