<?php

use App\Models\Enums\ContentStatus;
use App\Models\Enums\ContentType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->uuid('guid')->unique();
            $table->string("instagram_pk");
            $table->string("instagram_id");
            $table->string("instagram_code");
            $table->bigInteger("instagram_taken_at");
            $table->string("instagram_location")->nullable();
            $table->integer("instagram_comments_count")->nullable();
            $table->integer("instagram_likes_count")->nullable();
            $table->integer("instagram_views_count")->nullable();
            $table->string("instagram_caption", 2500)->nullable();
            $table->string("type", ContentType::cases());
            $table->jsonb("media");
            $table->string("thumbnail_img_path")->nullable();
            $table->foreignId('creator_id')
                ->constrained('creators', 'id', 'index_creators_contents')
                ->cascadeOnDelete();
            $table->enum('status', ContentStatus::cases())->default(ContentStatus::Active);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
