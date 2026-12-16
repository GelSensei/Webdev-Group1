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

        Schema::create('blog_users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('fullname', length: 255);
            $table->string('email', length: 255)->unique();
            $table->enum('status', ['Active', 'Inactive'])->nullable();
            $table->softDeletes();
        });

        Schema::create('blog_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', length: 127);
            $table->string('display_name', length: 255);
        });

        Schema::create('blog_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', length: 127);
            $table->string('display_name', length: 255);
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('blog_user_id')->nullable();
            $table->unsignedInteger('blog_category_id')->nullable();
            $table->string('title', length: 255);
            $table->string('description', length: 255);
            $table->text('content');
            $table->date('published_at');
            $table->date('modified_at');
            $table->softDeletes();
            $table->foreign('blog_user_id', 'fk_blog_user_id_FROM_blogs')->references('id')->on('blog_users')->nullOnDelete();
            $table->foreign('blog_category_id', 'fk_blog_category_id_FROM_blogs')->references('id')->on('blog_categories')->nullOnDelete();
        });

        Schema::create('blog_comments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('blog_id');
            $table->unsignedInteger('blog_user_id')->nullable();
            $table->text('comment');
            $table->dateTime('posted_at');
            $table->softDeletes();
            $table->foreign('blog_id', 'fk_blog_id_FROM_blog_comments')->references('id')->on('blogs')->cascadeOnDelete();
            $table->foreign('blog_user_id', 'fk_blog_user_id_FROM_blog_comments')->references('id')->on('blog_users')->nullOnDelete();
        });

        Schema::create('blog_tag_table', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('blog_tags_id');
            $table->unsignedInteger('blogs_id');
            $table->unique(['blog_tags_id', 'blogs_id']);
            $table->foreign('blog_tags_id', 'fk_blog_tags_id_FROM_blog_tag_table')->references('id')->on('blog_tags')->cascadeOnDelete();
            $table->foreign('blogs_id', 'fk_blogs_id_FROM_blog_tag_table')->references('id')->on('blogs')->cascadeOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('blog_users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('blog_comments', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        DB::statement('ALTER TABLE blogs DROP CONSTRAINT fk_blog_user_id_FROM_blogs');
        DB::statement('ALTER TABLE blogs DROP CONSTRAINT fk_blog_category_id_FROM_blogs');
        DB::statement('ALTER TABLE blog_tag_table DROP CONSTRAINT fk_blog_tags_id_FROM_blog_tag_table');
        DB::statement('ALTER TABLE blog_tag_table DROP CONSTRAINT fk_blogs_id_FROM_blog_tag_table');
        DB::statement('ALTER TABLE blog_comments DROP CONSTRAINT fk_blog_id_FROM_blog_comments');
        DB::statement('ALTER TABLE blog_comments DROP CONSTRAINT fk_blog_user_id_FROM_blog_comments');
        Schema::dropIfExists('blog_users');
        Schema::dropIfExists('blog_categories');
        Schema::dropIfExists('blog_tags');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('blog_comments');
        Schema::dropIfExists('blog_tag_table');

    }
    
};
