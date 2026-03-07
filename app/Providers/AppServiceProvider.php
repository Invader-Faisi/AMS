<?php

namespace App\Providers;

use App\Interfaces\AttendanceInterface;
use App\Interfaces\LeaveInterface;
use App\Interfaces\RolesPermissionsInterface;
use App\Interfaces\TaskInterface;
use App\Interfaces\UserInterface;
use App\Repositories\AttendanceRepo;
use App\Repositories\LeaveRepo;
use App\Repositories\RolesPermissionsRepo;
use App\Repositories\TaskRepo;
use App\Repositories\UserRepo;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserInterface::class, UserRepo::class);
        $this->app->bind(AttendanceInterface::class, AttendanceRepo::class);
        $this->app->bind(LeaveInterface::class, LeaveRepo::class);
        $this->app->bind(TaskInterface::class, TaskRepo::class);
        $this->app->bind(RolesPermissionsInterface::class, RolesPermissionsRepo::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
