<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chirps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('message', 255);
            $table->timestamps();
        });

        //  \DB::table('chirps')->insert([
        //     'user_id' => null,  // Because we don't have a user, we can just leave it off
        //     'message' => 'My first chirp in the database!',
        //     'created_at' => now(),  // Laravel doesn't give these by default when using DB
        //     'updated_at' => now()
        // ]);
        
        // \DB::table('chirps')->get();
       
    }

   


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chirps');
    }
};
