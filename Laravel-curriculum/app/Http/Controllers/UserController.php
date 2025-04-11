<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    // ユーザー一覧表示
    public function index()
    {
        $users = User::with('company')->get(); // 会社情報も取得
        return view('front.users.index', compact('users')); // ← 修正済み
    }

    // ユーザー詳細表示
    public function show(User $user)
    {
        $user->load(['company', 'books']); // 関連情報もロード
        return view('front.users.show', compact('user'));
    }

    // ユーザー削除処理
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'ユーザーを削除しました');
    }
}