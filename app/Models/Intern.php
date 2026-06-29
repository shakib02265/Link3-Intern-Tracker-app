<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intern extends Model
{
    protected $fillable = [

        'name',
        'email',
        'phone',

        'department',
        'mentor',

        'university',

        'start_date',
        'end_date',

        'status',
        'remarks',

    ];
    public function tasks()
{
    return $this->hasMany(
        Task::class
    );
}
public function workLogs()
{
    return $this->hasMany(
        \App\Models\WorkLog::class
    );
}
}