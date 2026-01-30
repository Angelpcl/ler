<?php
    /* @var $this yii\web\View */
    /* @var $model backend\models\cliente\Cliente */

    //$this->title = $model->clave;
    //$this->params['breadcrumbs'][] = 'Clientes';
    $this->params['breadcrumbs'][] = ['label' => 'Crear Ticket', 'url' => ['index']];
    $this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id], 'template' => "<li style='margin: 0 5px;'>{link}</li>\n"];
    $this->params['breadcrumbs'][] = ['label' => 'Editar', 'template' => "<li style='color: #0369a1; font-weight:bold; margin: 0 5px;'>{link}</li>\n"];
?>

<div class="operacion-ticket-update">
    <?= $this->render('_form', [
    	'model' => $model,
    ]) ?>
</div>
