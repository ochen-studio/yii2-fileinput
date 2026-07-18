<?php
/**
 * Файл класса RemovalSupervisorAssetBundle.php
 *
 * @copyright Copyright (c) 2019, Ochen
 * @link https://ochen.team
 */

namespace ochen\fileinput\assets;

use yii\web\AssetBundle;

/**
 * @package ochen\fileinput
 */
class RemovalSupervisorAssetBundle extends AssetBundle
{
    /**
     * @var array
     */
    public $js = [
        'js/file-removal-supervisor.js'
    ];

    /**
     * @var array
     */
    public $css = [];

    /**
     * @var array
     */
    public $depends = [
        'yii\web\JqueryAsset'
    ];

    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->sourcePath = __DIR__ . '/static';
    }
}