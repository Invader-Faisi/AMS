<?php

namespace App\Services;

use App\Interfaces\UserInterface;

class UserService
{
    /**
     * Create a new class instance.
     */

    public UserInterface $userInterface;
    public function __construct(UserInterface $user)
    {
        $this->userInterface = $user;
    }

    public function index()
    {
        return $this->userInterface->getUsers();
    }

}
