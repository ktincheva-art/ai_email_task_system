<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\EmailTaskAnalyzerInterface;
use App\Services\AI\FakeAIEmailAnalyzer;

class AppServiceProvider extends ServiceProvider {

    /**
     * Register any application services.
     */
    public function register(): void {
        $this->app->bind(EmailTaskAnalyzerInterface::class, FakeAIEmailAnalyzer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {
        //
    }
}
