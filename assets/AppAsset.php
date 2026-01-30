<?php
namespace app\assets;

use yii\web\AssetBundle;
use Yii;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $js = [
        'js/my_js/afterload.js',
        'js/toastr/toastr.min.js',
    ];

    public $css = [
        'css/style.css',
        'css/animate.css',
        //'css/esystems/theme.css',
        'css/my_css/helpers.css',
        'css/my_css/ui.css',
        'css/my_css/views.css',
        'css/toastr/toastr.min.css',
<<<<<<< HEAD
        'css/lerco-theme.css',
=======
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
    ];

    public $cssOptions = [
        'type' => 'text/css',
    ];

    public $depends = [
        'app\assets\EsysAsset',
        'app\assets\NiftyAsset',
    ];
}
