<?php
/* @var $this yii\web\View */
/* @var $user backend\models\user\User */

/* $this->title = 'Nuevo usuario';*/
$this->params['breadcrumbs'][] = ['label' => 'Usuarios / ', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Nuevo Usuario','template' => "<li style='color: #0369a1; font-weight: bold;'>{link}</li>\n"];

?>

<div class="admin-user-create">

    <?= $this->render('_form', [
		'user' => $user,
	]) ?>

</div>
