<?php

// 名前空間の宣言
declare(strict_types=1);

// 名前空間のインポート
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// EnsureUserHasNicknameミドルウェアクラス
class EnsureUserHasNickname
{
    /**
     * 受信リクエストを処理します。
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ユーザーが認証済みで、ニックネームがなく、現在のルートがニックネーム追加ページでない場合
        if (Auth::check() && !Auth::user()->nickname && !$request->routeIs('nickname.create')) {
            // ニックネーム追加ページにリダイレクト
            return redirect()->route('nickname.create');
        }

        // 次のミドルウェアまたはルートハンドラにリクエストを渡す
        return $next($request);
    }
} 