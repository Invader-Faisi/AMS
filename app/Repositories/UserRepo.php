<?php

namespace App\Repositories;

use App\Interfaces\UserInterface;
use App\Models\User;

class UserRepo implements UserInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getUsers(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return User::with('roles')->orderBy('created_at', 'desc')->paginate(10);
    }
}
