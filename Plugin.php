<?php namespace Pensoft\NewsExtension;

use Backend;
use Pensoft\Articles\Models\Article;
use Pensoft\Articles\Controllers\Article as ArticleController;
use Pensoft\Casestudies\Models\Data as Casestudy;
use System\Classes\PluginBase;

/**
 * NewsExtension Plugin Information File
 */
class Plugin extends PluginBase
{
    /**
     * @var array Plugin dependencies. Boot only runs after these are booted.
     */
    public $require = ['Pensoft.Articles', 'Pensoft.Casestudies'];

    /**
     * Returns information about this plugin.
     *
     * @return array
     */
    public function pluginDetails()
    {
        return [
            'name'        => 'NewsExtension',
            'description' => 'Extends Pensoft.Articles with a countries relation.',
            'author'      => 'Pensoft',
            'icon'        => 'icon-leaf'
        ];
    }

    /**
     * Register method, called when the plugin is first registered.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Boot method, called right before the request route.
     *
     * @return void
     */
    public function boot()
    {
        // Add a "casestudies" belongs-to-many relation to the Article model.
        Article::extend(function ($model) {
            $model->belongsToMany['casestudies'] = [
                Casestudy::class,
                'table'    => 'pensoft_articles_article_casestudy',
                'key'      => 'article_id',
                'otherKey' => 'casestudy_id',
                'order'    => 'title asc',
            ];
        });

        // Add the relation field to the Article backend form.
        ArticleController::extendFormFields(function ($form, $model, $context) {
            if (!$model instanceof Article) {
                return;
            }

            $form->addFields([
                'casestudies' => [
                    'label'    => 'Case studies',
                    'comment'  => 'Select one or more case studies',
                    'type'     => 'relation',
                    'nameFrom' => 'title',
                    'span'     => 'auto',
                ],
            ]);
        });
    }

    /**
     * Registers any front-end components implemented in this plugin.
     *
     * @return array
     */
    public function registerComponents()
    {
        return [];
    }

    /**
     * Registers any back-end permissions used by this plugin.
     *
     * @return array
     */
    public function registerPermissions()
    {
        return [];
    }

    /**
     * Registers back-end navigation items for this plugin.
     *
     * @return array
     */
    public function registerNavigation()
    {
        return [];
    }
}
