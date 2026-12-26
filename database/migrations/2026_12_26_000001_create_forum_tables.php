<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('category', 30)->index();
            $table->string('title', 140);
            $table->text('body');
            $table->boolean('visible')->default(true);
            $table->boolean('locked')->default(false);
            $table->boolean('pinned')->default(false);
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();
            $table->index(['visible','pinned','created_at']);
        });
        Schema::create('replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('visible')->default(true);
            $table->timestamps();
            $table->index(['topic_id', 'visible']);
        });
        foreach (['bookmarks'=>'topic_id', 'reply_likes'=>'reply_id'] as $name=>$key) {
            Schema::create($name, function (Blueprint $table) use ($key) {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId($key)->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->primary(['user_id', $key]);
            });
        }
    }

    public function down(): void
    {
        foreach (['reply_likes','bookmarks','replies','topics'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
