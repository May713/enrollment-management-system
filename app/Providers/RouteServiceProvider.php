<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
           

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));


            Route::group([
                
                'middleware' => ['web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/auth/web.php');
            });

            Route::group([
                'prefix' => 'user',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/user/web.php');
            });

            Route::group([
                'middleware' => ['web', 'auth:web' ,'role:staff,admin,teacher'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/dashboard/web.php');
            });

            Route::group([
                'prefix' => 'user-permission',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/permission/web.php');
            });
            
            Route::group([
                'prefix' => 'acedimic-level',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Academic/AcademicLevel/web.php');
            });

            Route::group([
                'prefix' => 'acedimic-year',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Academic/AcademicYear/web.php');
            });
            
            Route::group([
                'prefix' => 'acedimic-program',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Academic/AcademicProgram/web.php');
            });

            Route::group([
                'prefix' => 'acedimic-program-level',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Academic/AcademicProgramLevel/web.php');
            });

            Route::group([
                'prefix' => 'parent',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Students/Parent/web.php');
            });

            Route::group([
                'prefix' => 'student',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Students/Student/web.php');
            });

            Route::group([
                'prefix' => 'student',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Students/Report/web.php');
            });

            Route::group([
                'prefix' => 'student-record',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Students/StudentRecord/web.php');
            });

            Route::group([
                'prefix' => 'teacher',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Courses/Teacher/web.php');
            });

            Route::group([
                'prefix' => 'department',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Courses/Department/web.php');
            });

            Route::group([
                'prefix' => 'semester',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Courses/Semester/web.php');
            });
            Route::group([
                'prefix' => 'course',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Courses/Course/web.php');
            });

            Route::group([
                'prefix' => 'course-detail',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Courses/CourseDetail/web.php');
            });

            Route::group([
                'prefix' => 'enrollment',
                'middleware' => ['web', 'auth:web','role:student,staff'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Enrollment/web.php');
            });

            Route::group([
                'prefix' => 'student-card',
                'middleware' => ['web', 'auth:web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/StudentCard/web.php');
            });
            
            Route::group([
                'middleware' => ['web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Frontend/web.php');

            });    

            });  
            
            Route::group([
                'middleware' => ['web' ,'role:staff'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Backend/Students/Entrance/web.php');
            });  

             // Ensure this line exists to load your custom routes
            // Route::middleware('web')
            // ->namespace($this->namespace)
            // ->group(base_path('routes/Frontend/Courses/web.php'));
            Route::group([
                'middleware' => ['web'],
                'namespace' => $this->namespace,
            ], function ($router) {
                require base_path('routes/Frontend/Courses/web.php');
            }); 

        
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
