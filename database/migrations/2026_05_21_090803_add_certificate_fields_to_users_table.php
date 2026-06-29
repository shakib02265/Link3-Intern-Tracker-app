<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::table(

            'users',

            function (
                Blueprint $table
            ) {

                $table->boolean(

                    'certificate_requested'

                )->default(false);




                $table->boolean(

                    'certificate_approved'

                )->default(false);

            }

        );

    }








    public function down(): void
    {

        Schema::table(

            'users',

            function (
                Blueprint $table
            ) {

                $table->dropColumn([

                    'certificate_requested',

                    'certificate_approved'

                ]);

            }

        );

    }

};