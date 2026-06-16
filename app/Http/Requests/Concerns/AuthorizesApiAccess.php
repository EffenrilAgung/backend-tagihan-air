<?php

namespace App\Http\Requests\Concerns;

trait AuthorizesApiAccess
{
    protected function userIsAuthenticated(): bool
    {
        return $this->user() !== null;
    }

    protected function userIsAdmin(): bool
    {
        return $this->user()?->peran === 'admin';
    }
}
