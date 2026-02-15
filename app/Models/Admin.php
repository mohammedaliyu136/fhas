<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guarded = [];

    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->map(function ($segment) {
                return strtoupper(substr($segment, 0, 1));
            })
            ->take(2)
            ->join('');
    }
}
