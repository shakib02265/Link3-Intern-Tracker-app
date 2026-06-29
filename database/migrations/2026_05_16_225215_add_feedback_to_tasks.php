<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            $table->text('intern_comment')
                ->nullable();

            $table->text('supervisor_feedback')
                ->nullable();

        });
    }



    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            $table->dropColumn([

                'intern_comment',

                'supervisor_feedback'

            ]);

        });
    }
};