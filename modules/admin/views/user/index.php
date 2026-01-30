<?php
use yii\helpers\Html;
use app\assets\BootstrapTableAsset;

BootstrapTableAsset::register($this);
/* @var $this yii\web\View */
/* $this->title = 'Usuarios'; */
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'template' => "<li style='color: #3f5f8f; font-weight:bold;'>{link}</li>\n"];

?>
<!-- Encabezado principal -->
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1 style="font-size: 46px; font-weight: 800; color: #3f5f8f; margin: 0;">Usuarios</h1>
   <div class="form-group">
        <div class="ibox">
             <!-- Seleccion de Usuarios internos y externos -->
            <ul class="nav nav-tabs" role="tablist">
                <li>
                    <a data-toggle="tab"  class="nav-link active" href="#tab-index">Usuarios Internos</a>
               </li>
                <li>
                  <a data-toggle="tab" class="nav-link" href="#tab-usuario-externo">Usuarios Externos</a>
                </li>
          </ul>
        </div>
    </div>
</div>
<div class="tabs-container">
    <div class="tab-content">
        <div id="tab-index" class="tab-pane active">
            <?= $this->render('_index_interno',[
                "can"   => $can
                ]) ?>
        </div>
        <div id="tab-usuario-externo" class="tab-pane">
                <?= $this->render('_index_externo',[
                "can"   => $can
                ]) ?>
        </div>
    </div>
</div>





















