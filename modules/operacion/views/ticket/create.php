<?php
$this->params['breadcrumbs'][] = $this->title ;
$this->params['breadcrumbs'][] = ['label' => 'Crear ticket', 'template' => "<li style='color: #0369a1; font-weight:bold;'>{link}</li>\n"];
?>
<div class="operacion-ticket-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
