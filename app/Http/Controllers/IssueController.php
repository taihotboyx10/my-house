<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Issue;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IssueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        try {
            // クエリビルダの初期化
            $query = Issue::query();

            // 検索テキストのフィルタリング
            if ($request->filled('search_text')) {
                $searchText = $request->input('search_text');
                $query->where(function (Builder $subQuery) use ($searchText) {
                    $subQuery->where('issue_title', 'like', "%{$searchText}%")
                             ->orWhere('issue_detail', 'like', "%{$searchText}%")
                             ->orWhere('solution', 'like', "%{$searchText}%")
                             ->orWhere('selected_solution', 'like', "%{$searchText}%");
                });
            }

            // 作成日（From）のフィルタリング
            if ($request->filled('created_from')) {
                $query->whereDate('created_at', '>=', $request->input('created_from'));
            }

            // 作成日（To）のフィルタリング
            if ($request->filled('created_to')) {
                $query->whereDate('created_at', '<=', $request->input('created_to'));
            }

            // ステータスのフィルタリング
            $status = $request->input('status'); // 'resolved', 'unresolved', '', または null

            if ($status === 'resolved') {
                $query->whereNotNull('resolved_at');
            } elseif ($status === 'unresolved') {
                $query->whereNull('resolved_at');
            } elseif (!$request->exists('status')) { // 'status' パラメータがURLに全く存在しない場合 (初期ロード)
                // 初期ページロード時は 'unresolved' をデフォルトとする
                $query->whereNull('resolved_at');
            }
            // $status が '' (「すべて」が選択された場合) の場合、上記の条件は満たされず、
            // ステータスフィルターは適用されません。これは正しい動作です。

            // created_atの降順でソートし、ページネーションを適用します
            $issues = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

            // ビューにissuesとリクエストパラメータを渡します
            return view('issues.index', [
                'issues' => $issues,
                'request' => $request, // フィルター値をビューで保持するため
            ]);
        } catch (\Exception $e) {
            // エラーログを記録
            Log::error('Error fetching issues: ' . $e->getMessage());
            // エラーページにリダイレクトするか、エラーメッセージと共にビューを返す
            // ここでは一般的なエラービューを返す例を示します（実際に'errors.generic'ビューが存在すると仮定）
            // return response()->view('errors.generic', [], 500);
            // もしくは、例外を再スローしてLaravelのデフォルトハンドラに処理させる
            throw $e; // まずは再スローし、Laravelのデフォルトエラー処理に任せる
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // 新規課題作成フォームのビューを返す
        try {
            Log::info('Displaying create issue form.');
            return view('issues.create');
        } catch (\Exception $e) {
            Log::error('Error displaying create issue form: ' . $e->getMessage(), ['exception' => $e]);
            // より汎用的なエラーページにリダイレクトするか、エラーを再スローする
            // ここでは、Laravelのデフォルトエラーハンドラに任せるために再スローします。
            throw $e;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // バリデーションルール
        $validatedData = $request->validate([
            'issue_title' => ['required', 'string', 'max:255'],
            'issue_detail' => ['required', 'string', 'max:65535'], // TEXT型を想定
            'solution' => ['nullable', 'string', 'max:65535'], // 追加: solution (任意入力)
            'selected_solution' => ['nullable', 'string', 'max:65535'], // 追加: selected_solution (任意入力)
        ]);

        try {
            // 認証済みユーザーIDを取得
            $userId = Auth::id();
            if (!$userId) {
                // 通常、authミドルウェアで保護されているため、ここには到達しないはずです
                Log::warning('Attempt to store issue without authenticated user.');
                return redirect()->route('issues.create')
                                 ->with('error', __('Failed to create issue. User not authenticated.'))
                                 ->withInput();
            }

            // 新規課題を作成して保存
            $issue = new Issue();
            $issue->user_id = $userId;
            $issue->issue_title = $validatedData['issue_title'];
            $issue->issue_detail = $validatedData['issue_detail'];
            $issue->solution = $validatedData['solution'] ?? null; // 追加
            $issue->selected_solution = $validatedData['selected_solution'] ?? null; // 追加
            // resolved_at はデフォルトで null のはずなので、ここでは設定不要
            $issue->save();

            Log::info('Issue created successfully.', ['issue_id' => $issue->id, 'user_id' => $userId]);

            // 成功メッセージと共に課題一覧ページにリダイレクト
            return redirect()->route('issues.index')
                             ->with('status', __('Issue created successfully!'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            // バリデーション例外はLaravelが自動的に処理するため、通常ここには到達しませんが、念のため。
            Log::warning('Validation failed during issue creation.', [
                'user_id' => Auth::id(),
                'errors' => $e->errors(),
                'input' => $request->except('password', 'password_confirmation') // 機密情報を除外
            ]);
            // Laravelが自動的にリダイレクトするので、ここでは何もしません。
            throw $e;
        } catch (\Exception $e) {
            Log::error('Failed to store issue: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'input' => $request->except('password', 'password_confirmation'), // 機密情報を除外
                'exception' => $e
            ]);

            // エラーメッセージと共に課題作成ページにリダイレクト
            return redirect()->route('issues.create')
                             ->with('error', __('Failed to create issue. Please try again.'))
                             ->withInput(); // 入力値をセッションに保持
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Issue $issue)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Issue $issue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Issue $issue)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Issue $issue)
    {
        //
    }
}
