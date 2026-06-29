<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    
    protected $fillable = [

        'name',

        'email',

        'password',

        'role_id',

        'photo',
        
        'certificate_requested',

       'certificate_approved',

    ];






    protected $hidden = [

        'password',

        'remember_token',

    ];







    protected function casts(): array
    {

        return [

            'password' => 'hashed',

        ];

    }








    public function role()
    {

        return $this->belongsTo(

            Role::class

        );

    }








    public function isAdmin()
    {

        return $this->role_id == 1;

    }








    public function isSupervisor()
    {

        return $this->role_id == 2;

    }








    public function isIntern()
    {

        return $this->role_id == 3;

    }








    public function getPhotoUrlAttribute()
    {

        if($this->photo)
        {

            return asset(

                'storage/'.$this->photo

            );

        }



        return null;

    }


}