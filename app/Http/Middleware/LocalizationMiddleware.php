<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class LocalizationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // セッションからロケールを取得し、存在すればアプリケーションのロケールを設定
        if (Session::has('locale')) {
            $locale = Session::get('locale');
            if (array_key_exists($locale, config('app.available_locales'))) {
                App::setLocale($locale);
            }
        }
        // そうでなければ、config/app.php のデフォルトロケールを使用

        return $next($request);
    }
}
