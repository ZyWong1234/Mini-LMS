<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class Student extends Authenticatable implements FilamentUser
{
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['passwrod' => 'hashed'];
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
}
