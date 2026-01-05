<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('creators', function (Blueprint $table) {
            $table->id();
            $table->uuid('guid')->unique();
            $table->integer('instagram_user_pk')->unique();
            $table->string('instagram_username')->unique();
            $table->string('instagram_full_name')->unique();
            $table->boolean('instagram_is_private')->default(false);
            $table->boolean('instagram_is_verified')->default(true);
            $table->integer('instagram_follower_count')->nullable();
            $table->string('instagram_biography')->nullable();
            $table->integer('instagram_media_count');
            $table->string('instagram_external_url')->nullable();
            $table->string('instagram_contact_email')->nullable();
            $table->string('instagram_contact_phone_number')->nullable();
            $table->string('profile_img_path')->nullable();
            $table->timestamps();
        });

        Schema::create('followings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users', 'id', 'index_followings_users')
                ->cascadeOnDelete();
            $table->foreignId('creator_id')
                ->constrained('creators', 'id', 'index_followings_creators')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creators');
        Schema::dropIfExists('follows');
    }
};
