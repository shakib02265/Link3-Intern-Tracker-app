<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    protected $fillable = [

        'title',

        'intern_id',

        'due_date',

        'deadline',

        'priority',

        'status',

        'work_description',

        'problem_report',

        'submission_file',

        'feedback'

    ];








    public function intern()
    {

        return $this->belongsTo(

            User::class,

            'intern_id'

        );

    }

}