<?php

// app/Providers/ViewComposerServiceProvider.php
namespace App\Providers;

use App\Helpers\SeoHelper;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function register() {}

    public function boot()
{
    View::composer('frontend.layouts.app', function ($view) {
        $routeName = request()->route()?->getName() ?? 'home';

        // Product show pages handle their own meta via @section overrides
        if ($routeName === 'frontend.products.show') {
            $view->with('seo', null);
            return;
        }

        $keyMap = [
            'home'                 => 'home',
            'about'                => 'about',
            'contact'              => 'contact',
            'frontend.products.index' => 'products',
            'faq'                  => 'faq',
            'terms-and-conditions' => 'terms-and-conditions',
        ];

        $pageKey = $keyMap[$routeName] ?? explode('.', $routeName)[0];
        $seo     = SeoHelper::get($pageKey) ?? SeoHelper::get('home');

        $view->with('seo', $seo);
    });
}
}