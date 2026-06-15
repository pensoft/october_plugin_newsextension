<?php namespace Pensoft\NewsExtension\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

/**
 * Creates the pivot table linking Pensoft.Articles articles to
 * Pensoft.Casestudies case studies (belongs-to-many).
 */
class CreateArticleCasestudyPivotTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_articles_article_casestudy', function ($table) {
            $table->integer('article_id')->unsigned();
            $table->integer('casestudy_id')->unsigned();
            $table->primary(['article_id', 'casestudy_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_articles_article_casestudy');
    }
}
