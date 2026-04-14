<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * このメソッドでは、アプリケーションのサービスコンテナにサービスをバインディングします。
     * 例えば、外部APIや自作のサービスクラスを登録する場所です。
     */
    public function register(): void
    {
        // 例: 例えば、カスタムサービスやライブラリのバインディング
        // $this->app->bind(SomeServiceInterface::class, SomeServiceImplementation::class);
    }

    /**
     * Bootstrap any application services.
     *
     * アプリケーションが起動した後に、必要なサービスをブートストラップする場所です。
     * 例えば、イベントリスナーの登録、設定の読み込みなどが行えます。
     */
    public function boot(): void
    {
        // 例: 例えば、リソースの公開や初期設定など
        // if ($this->app->environment('production')) {
        //     // 本番環境で行いたい処理
        // }
    }
}
