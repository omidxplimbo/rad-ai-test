<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableContentFileItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('content')->create('content_file_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('content_file_id')->unsigned();
            $table->string('type');
            $table->string('content_unique_id')->nullable();
            $table->integer('entity_id')->nullable();
            $table->tinyText('name');
            $table->text('content_description')->nullable();
            $table->text('tags')->nullable();
            $table->text('tag_trees')->nullable();
            $table->tinyText('tag_tree_category_name')->nullable();
            $table->integer('version')->nullable();
            $table->tinyText('keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('can_comment');
            $table->boolean('can_like');
            $table->boolean('can_rate');
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->string('content_type_unique_id')->nullable();
            $table->boolean('enable')->nullable();
            $table->binary('lg_content')->nullable();
            $table->boolean('is_searchable')->nullable();
            $table->integer('provider_business_id')->nullable();
            $table->binary('fields');
            $table->string('tryCount')->default(1);
            $table->string('status')->default('waiting');
            $table->binary('response')->nullable();
            $table->timestamp('response_date')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('content_file_id')->references('id')->on('content_files');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('content')->dropIfExists('content_file_items');
    }
}
