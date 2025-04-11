<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\View\View;

class FrontPageController extends Controller
{
    /**
     * トップページ
     */
    public function top(): View
    {
        // 企業データを取得
        $companies = Company::all();

        // topビューに企業データを渡す
        return view('front.page.top', compact('companies'));
    }

    /**
     * aboutページ
     */
    public function about(): View
    {
        // ユーザーと関連する企業データを取得
        $users = User::with('company')->get();

        // aboutビューにユーザーデータを渡す
        return view('front.page.about', compact('users'));
    }
}