<?php
/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;
use app\widgets\Alert;
use app\assets\AppAsset;

$this->registerLinkTag(['rel' => 'shortcut icon', 'href' => Url::to(Yii::$app->params['settings']['img-ico']), 'type' => "image/x-icon"]);
$this->registerLinkTag(['rel' => 'icon', 'href' => Url::to(Yii::$app->params['settings']['img-ico']), 'type' => "image/x-icon"]);
// CSS del datepicker
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css');

// JS del datepicker (después de jQuery)
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js', [
    'depends' => [\yii\web\JqueryAsset::class]
]);

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title . ($this->title ? ' | ' : '') . Yii::$app->name) ?></title>
        <?php $this->head() ?>
    </head>

    <body data-url-root="<?= Url::home(true) ?>" class="top-navigation">
        <?php $this->beginBody() ?>

        <div id="wrapper" class="rhinus-layout">

            <?php if (Yii::$app->user->can('ticketView')): ?>
            <aside class="rhinus-sidebar">
                <div class="rhinus-sidebar__brand">
                    <img src="<?= Url::to('@web/img/Logo-Rhinos.png') ?>" alt="Rhinos" class="rhinus-sidebar__logo">
                </div>

                <nav class="rhinus-sidebar__nav">
                    <a class="rhinus-sidebar__item active" href="<?= Url::to(['/operacion/ticket/index']) ?>">
                        <i class="fa fa-ticket"></i><span>Tickets</span>
                    </a>
                    <a class="rhinus-sidebar__item" href="<?= Url::to(['/admin/user/index']) ?>">
                        <i class="fa fa-users"></i><span>Usuarios</span>
                    </a>
                    <a class="rhinus-sidebar__item" href="<?= Url::to(['/operacion/ticket/index-proyectos']) ?>">
                        <i class="fa fa-desktop"></i><span>Proyectos</span>
                    </a>
                    <a class="rhinus-sidebar__item" href="<?= Url::to(['/operacion/ticket/index-productos']) ?>">
                        <i class="fa fa-folder-open"></i><span>Productos</span>
                    </a>
                    <a class="rhinus-sidebar__item" href="<?= Url::to(['/operacion/ticket/index-clientes']) ?>">
                        <i class="fa fa-handshake-o"></i><span>Empresas</span>
                    </a>
                </nav>
            </aside>
            <?php endif; ?>

            <div id="page-wrapper" class="white-bg rhinus-main">

                <!-- =========================================================
                     (1) HEADER VIEJO (BARRA AZUL + NAVBAR) -> CAUSABA BLOQUE ENORME
                     NO SE BORRA, SE COMENTA.
                     ========================================================= -->
                <?php /* ?>
                <div class="row border-bottom ">
                    <div style="background-color: #0369a1; padding: 15px; width: 100%;"></div>
                    <nav class="navbar navbar-expand-lg navbar-static-top" role="navigation">
                          <!--<a href="<?= Url::home(true) ?>" class="navbar-brand"><?= Yii::$app->name ?></a>-->
                        <!-- <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fa fa-reorder"></i>
                        </button>-->
=======
        <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700&amp;subset=latin" rel="stylesheet">
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title . ($this->title? ' | ': '') . Yii::$app->name) ?></title>
        <?php $this->head() ?>
    </head>
    <body data-url-root="<?= Url::home(true) ?>" class="top-navigation" >
        <?php $this->beginBody() ?>
        <div id="wrapper">
            <div id="page-wrapper" class="white-bg">
                <div class="row border-bottom ">
                   <div style="background-color: #0369a1; padding: 15px; width: 100%;"></div>
                    <nav class="navbar navbar-expand-lg navbar-static-top" role="navigation">
                          <!--<a href="<?= Url::home(true) ?>" class="navbar-brand"><?= Yii::$app->name ?></a>-->
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fa fa-reorder"></i>
                        </button>
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
                        <!--<div class="navbar-collapse collapse"  id="navbar">
                                <?= Yii::$app->nifty->get_menu() ?>
                        </div>-->
                           <div class="navbar-collapse collapse" id="navbar" style="display: flex; justify-content: space-between; align-items: center; width: 100%; background-color: rgb(255, 255, 255);">
                            <!-- Logo y menú si es admin -->
                            <div style="display: flex; align-items: center;">
                                <div style="font-size: 40px; font-weight: bold; color:#0369a1; padding: 10px 30px 10px 50px; border-radius: 5px;">
                                        <img src="<?= Url::to('@web/img/Logo-Rhinos.png') ?>" alt="Logo" style="width: 150px; height: auto;">
                                </div>
<<<<<<< HEAD

                                <!--VOLVEMOS AL MENU COMO QUIERO LO COMENTAMOS MIENTRAS-->
                                <!--<?php if (Yii::$app->user->can('ticketView')): ?>-->
                                    <!-- Menú admin -->
                                    <!--<div class="dropdown">
=======
                                <?php if (Yii::$app->user->can('ticketView')): ?>
                                    <!-- Menú admin -->
                                    <div class="dropdown">
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
                                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#216aa5; font-weight: bold; font-size: 20px;">
                                            <i class="fa fa-tasks" aria-hidden="true"></i> <span class="caret"></span>
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a href="<?= Url::to(['/operacion/ticket/index']) ?>" style="color: black;" onmouseover="this.style.color='#0369a1'" onmouseout="this.style.color='black'"><i class="fa fa-ticket"></i> Tickets</a></li>
                                            <li><a href="<?= Url::to(['/admin/user/index']) ?>" style="color: black;" onmouseover="this.style.color='#0369a1'" onmouseout="this.style.color='black'"><i class="fa fa-users"></i> Usuarios</a></li>
                                            <li><a href="<?= Url::to(['/operacion/ticket/index-proyectos']) ?>" style="color: black;" onmouseover="this.style.color='#0369a1'" onmouseout="this.style.color='black'"><i class="fa fa-desktop"></i> Proyectos</a></li>
                                            <li><a href="<?= Url::to(['/operacion/ticket/index-productos']) ?>" style="color: black;" onmouseover="this.style.color='#0369a1'" onmouseout="this.style.color='black'"><i class="fa fa-folder-open"></i> Productos</a></li>
                                            <li><a href="<?= Url::to(['/operacion/ticket/index-clientes']) ?>" style="color: black;" onmouseover="this.style.color='#0369a1'" onmouseout="this.style.color='black'"><i class="fa fa-handshake-o"></i> Empresas</a></li>
                                        </ul>
<<<<<<< HEAD
                                    </div>-->
                               <!-- <?php endif; ?>-->
=======
                                    </div>
                                <?php endif; ?>
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
                            </div>
                            <!-- Íconos a la derecha -->
                            <div style="display: flex; align-items: center;">
                                <?= Html::a(
                                    '<i class="fa fa-sign-out" style="padding: 10px 30px 10px 50px; font-size: 30px; color:#0369a1; margin-right:20px;" onmouseover="this.style.color=\'black\'" onmouseout="this.style.color=\'#0369a1\'"></i>',
                                    ['/admin/user/logout'],
                                    ['data-method' => 'post', 'style' => 'color: black;', 'title' => 'Cerrar sesión']
                                ) ?>
                            </div>
<<<<<<< HEAD
                        </div>
                    </nav>
                </div>
                <?php */ ?>

                <!-- =========================================================
                     (2) TOPBAR NUEVO (AQUÍ VAN: “Gestiona…” + Breadcrumbs)
                     Esto es lo que estás seleccionando en tu captura.
                     ========================================================= -->
                <header class="rhinus-topbar">
                    <div class="rhinus-topbar__left">
                        <div class="rhinus-topbar__meta">
                            <div class="rhinus-topbar__subtitle">Gestiona, filtra y crea  tus tickets</div>

                            <div class="rhinus-topbar__crumbs">
                                <?= Breadcrumbs::widget([
                                    'homeLink' => [
                                        'label' => Yii::t('yii', 'Inicio'),
                                        'url'   => Yii::$app->homeUrl,
                                    ],
                                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                                    'itemTemplate' => '<li class="breadcrumb-item">{link}</li>',
                                    'activeItemTemplate' => "<li class=\"breadcrumb-item \"><strong>{link}</strong></li>",
                                    'tag' => 'ol',
                                ]) ?>
                            </div>
                        </div>

                        <!--<div class="rhinus-topbar__search">
                            <i class="fa fa-search"></i>
                            <input type="text" placeholder="Buscar ticket por ID, empresa, descripción..." autocomplete="off">
                        </div>-->
                      
                        
                    </div>

                    <div class="rhinus-topbar__actions">

                        <!--<a href="#" class="rhinus-topbar__iconbtn" title="Notificaciones">
                            <i class="fa fa-bell-o"></i>
                        </a>--> <!--dice dani que siempre no-->

                        <div class="dropdown">
                            <a href="#" class="rhinus-topbar__chip dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span><?= Html::encode(Yii::$app->user->identity->username ?? 'rhinus-ticket') ?></span>
                                <i class="fa fa-caret-down"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-right">
                                <div class="rhinus-sidebar__footer">
                                   <?= Html::a(
                                       '<i class="fa fa-sign-out"></i><span>Cerrar sesión</span>',
                                        ['/admin/user/logout'],
                                       ['data-method' => 'post', 'class' => 'rhinus-sidebar__item rhinus-logout']
                                  ) ?>
                                </div>
                            
                            </ul>
                        </div>

                    </div>
                </header>

                <!-- =========================================================
                     (3) TU BLOQUE VIEJO DE NOTIFICACIONES (YA ESTABA COMENTADO)
                     NO SE TOCA.
                     ========================================================= -->
                <?php /* ?>
=======
                        </div>      
                    </nav>
                </div>


               <?php /* ?>
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
                <div class="row border-bottom">
                    <nav class="navbar navbar-static-top  " role="navigation" style="margin-bottom: 0">
                        <?= Yii::$app->nifty->get_notification_dropdown() ?>
                    </nav>
                </div>

                <div class="row wrapper border-bottom white-bg page-heading" style="margin-bottom: 1%;">
                    <div class="col-sm-4" id = "page-title">
                        <h2><?=$this->title?></h2>
                         <?= Breadcrumbs::widget([
                            'homeLink' => [
                                'label' => Yii::t('yii', 'Inicio'),
                                'url'   => Yii::$app->homeUrl,
                            ],
                            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                            'itemTemplate' => '<li class="breadcrumb-item">{link}</li>',
                            'activeItemTemplate' => "<li class=\"breadcrumb-item \"><strong>{link}</strong></li>",
                            'tag' => 'ol',
                        ]) ?>
                    </div>
                </div>
                */?>

<<<<<<< HEAD
                <!-- =========================================================
                     (4) PAGE HEADING: DEJAMOS SOLO EL TÍTULO
                     Breadcrumbs ya están en el TOPBAR (para que queden arriba como quieres).
                     ========================================================= -->
                <div class="row wrapper border-bottom white-bg page-heading rhinus-page-heading">
                    <div class="col-sm-4" id="page-title">
                        <h2><?=$this->title?></h2>

                        <?php /* MOVIDO A TOPBAR (para evitar duplicados)
                        <?= Breadcrumbs::widget([
=======
                <div style="padding-left: 40px;" class="row wrapper border-bottom white-bg page-heading" >
                    <div class="col-sm-4" id = "page-title" >
                        <h2><?=$this->title?></h2>
                         <?= Breadcrumbs::widget([
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
                            'homeLink' => [
                                'label' => Yii::t('yii', 'Inicio'),
                                'url'   => Yii::$app->homeUrl,
                            ],
                            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                            'itemTemplate' => '<li class="breadcrumb-item">{link}</li>',
                            'activeItemTemplate' => "<li class=\"breadcrumb-item \"><strong>{link}</strong></li>",
                            'tag' => 'ol',
                        ]) ?>
<<<<<<< HEAD
                        */ ?>
                    </div>
                </div>

                <div id="page-content" class="wrapper wrapper-content animated fadeInRight">
                    <!--  <?= Alert::widget(); ?>-->
                    <?= $content ?>
                </div>

                <div id="footer" class="footer">
                    <div class="float-right">Versión <strong><?=Yii::$app->version?></strong></div>
                    <div>
                        <p class="text-sm">Powered by <strong><a target='_blank' href="http://lerco.mx">Lerco Solutions</a></strong>
=======
                    </div>
                </div>

                <div id="page-content" class=" wrapper wrapper-content animated fadeInRight" >
                  <!--  <?= Alert::widget(); ?>-->
                    <?= $content ?>
                </div>
                <div id="footer" class="footer">
                    <div class="float-right">Versión <strong><?=Yii::$app->version?></strong></div>
                    <div>
                        <p class="text-sm">Powered by <strong><a target='_blank' href="http://lerco.mx">Lerco solutions</a></strong>
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
                            &#0169; <?= date('Y') . ' ' . Yii::$app->name?>
                        </p>
                    </div>
                </div>

            </div>
        </div>

<<<<<<< HEAD
=======
        
>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
