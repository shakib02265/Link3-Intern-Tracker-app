<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLog extends Model
{

    protected $fillable = [

        'intern_id',

        'date',

        'hours',

        'work_done',

        'status'

    ];








    public function user()
    {

        return $this->belongsTo(

            User::class,

            'intern_id'

        );

    }

}