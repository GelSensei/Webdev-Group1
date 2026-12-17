<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        // For assigning 'status_id' as foreign key, 
        // '$table->unsignedInteger('status_id')' with 
        // '$table->foreign('status_id')->references('id')->on('statuses');' 
        // is similar to...
        // 'status_id INT UNSIGNED NOT NULL AUTO_INCREMENT' with 
        // 'CONSTRAINT fk_status FOREIGN KEY (status_id) REFERENCES statuses(id)'.

        // To create a constraint, use...
        // 'DB::statement( [QUERY] );'

        Schema::create('statuses', function(Blueprint $table) {
            $table->increments('id');
            $table->string('name', length: 127);
            $table->string('display_name', length: 127);
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('status_id')->nullable();
            $table->string('full_name', length: 255);
            $table->string('email', length: 255)->unique();
            $table->softDeletes();
            $table->foreign('status_id', 'fk_status_id_FROM_users')->references('id')->on('statuses')->nullOnDelete();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', length: 127);
            $table->string('display_name', length: 255);
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', length: 127);
            $table->string('display_name', length: 255);
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->string('title', length: 255);
            $table->string('description', length: 255);
            $table->text('content');
            $table->date('published_at');
            $table->date('modified_at');
            $table->softDeletes();
            $table->foreign('user_id', 'fk_user_id_FROM_blogs')->references('id')->on('users')->nullOnDelete();
            $table->foreign('category_id', 'fk_category_id_FROM_blogs')->references('id')->on('categories')->nullOnDelete();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('blog_id');
            $table->unsignedInteger('user_id')->nullable();
            $table->text('comment');
            $table->dateTime('posted_at');
            $table->softDeletes();
            $table->foreign('blog_id', 'fk_blog_id_FROM_comments')->references('id')->on('blogs')->cascadeOnDelete();
            $table->foreign('user_id', 'fk_user_id_FROM_comments')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('blog_tag_table', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('tag_id');
            $table->unsignedInteger('blog_id');
            $table->unique(['tag_id', 'blog_id']);
            $table->foreign('tag_id', 'fk_tag_id_FROM_blog_tag_table')->references('id')->on('tags')->cascadeOnDelete();
            $table->foreign('blog_id', 'fk_blog_id_FROM_blog_tag_table')->references('id')->on('blogs')->cascadeOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        DB::statement('ALTER TABLE users DROP CONSTRAINT fk_status_id_FROM_users');
        DB::statement('ALTER TABLE blogs DROP CONSTRAINT fk_user_id_FROM_blogs');
        DB::statement('ALTER TABLE blogs DROP CONSTRAINT fk_category_id_FROM_blogs');
        DB::statement('ALTER TABLE blog_tag_table DROP CONSTRAINT fk_tag_id_FROM_blog_tag_table');
        DB::statement('ALTER TABLE blog_tag_table DROP CONSTRAINT fk_blog_id_FROM_blog_tag_table');
        DB::statement('ALTER TABLE comments DROP CONSTRAINT fk_blog_id_FROM_comments');
        DB::statement('ALTER TABLE comments DROP CONSTRAINT fk_user_id_FROM_comments');
        Schema::dropIfExists('statuses');
        Schema::dropIfExists('users');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('blog_tag_table');

    }
    
};
