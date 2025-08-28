<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
  

        $this->app->bind(\Service\User\Service::class);
        $this->app->bind(\Service\Dashboard\Service::class);
        $this->app->bind(\Service\Permission\Service::class);
        $this->app->bind(\Service\Backend\AcademicLevel\Service::class);
        $this->app->bind(\Service\Backend\AcademicProgram\Service::class);
        $this->app->bind(\Service\Backend\AcademicYear\Service::class);
        $this->app->bind(\Service\Backend\Course\Service::class);
        $this->app->bind(\Service\Backend\Student\Service::class);
        $this->app->bind(\Service\Backend\Enrollment\Service::class);
        $this->app->bind(\Service\Backend\Teacher\Service::class);
        $this->app->bind(\Service\Backend\Department\Service::class);
        $this->app->bind(\Service\Backend\Parent\Service::class);
        $this->app->bind(\Service\Backend\Semester\Service::class);
        $this->app->bind(\Service\Backend\StudentRecord\Service::class);
        $this->app->bind(\Service\Backend\StudentCard\Service::class);


    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();

        // Collection::macro('paginateCollection', function($perPage, $total = null, $page = null, $pageName = 'page') {

        //     $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

        //     return new LengthAwarePaginator(

        //         $this->forPage($page, $perPage),

        //         $total ?: $this->count(),

        //         $perPage,

        //         $page,

        //         [

        //             'path' => LengthAwarePaginator::resolveCurrentPath(),

        //             'pageName' => $pageName,

        //         ]

        //     );

        // });

        if (!Collection::hasMacro('paginateCollection')) {

            Collection::macro('paginateCollection',
                function ($perPage = 15, $page = null, $options = []) {
                $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
                return (new LengthAwarePaginator(
                        $this->forPage($page, $perPage)->values()->all(),
                        $this->count(),
                        $perPage,
                        $page,
                        $options
                    )
                )->withPath('');
            });
        }

    }
}