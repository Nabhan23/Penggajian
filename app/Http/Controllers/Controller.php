<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /**
     * Get the route prefix for the current user's role.
     */
    protected function getRoutePrefix(): string
    {
        $slug = Auth::check() ? (Auth::user()->role?->slug ?? 'guest') : 'guest';
        return match($slug) {
            'employee' => 'employee.',
            'hrd' => 'hrd.',
            default => 'admin.',
        };
    }
}
