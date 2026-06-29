<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'work_logs',

            function (
                Blueprint $table
            ) {

                $table->id();

                $table->foreignId(
                    'intern_id'
                );

                $table->date(
                    'date'
                );

                $table->text(
                    'work_done'
                );

                $table->integer(
                    'hours'
                );

                $table->text(
                    'issues'
                )->nullable();

                $table->string(
                    'status'
                )->default(
                    'Pending'
                );

                $table->timestamps();

            }
        );
    }


    public function down(): void
    {
        Schema::dropIfExists(
            'work_logs'
        );
    }
};