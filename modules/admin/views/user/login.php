<?php
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\LoginForm */

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use app\assets\AppAsset;
use app\widgets\Alert;

AppAsset::register($this);

$this->title = "Iniciar sesión";
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title . ($this->title? ' | ': '') . Yii::$app->name) ?></title>
        <?php $this->head() ?>
    </head>
    <body class="gray-bg">
        <?php $this->beginBody() ?>
            <div id="container" class="cls-container">
                <div id="bg-overlay8" class="bg-img"></div>

                <div class="cls-content" style="position: relative;">
                    <?= Alert::widget(); ?>

                   <div class="cls-content-sm panel panel-colorful loginscreen animated fadeInDown" style="max-width: 350px; margin-right:300px; text-align:center;">

                        <div class="panel-body " >
                            <div class="mar-ver pad-btm">
                              <h3 class="h4 mar-no" style="font-weight: bold; font-size: 20px; color:black;">Iniciar sesión</h3>

                               <p class="text-muted">Ingresa con tu cuenta de usuario</p>

                                <div class="mar-hor mar-top" style="margin: 20px 0;">
                                    <?= Html::img(Url::to('@web/img/Logo-Rhinos.png'), ['class' => 'img-responsive','style' => 'text-align: center;width: 70%;' ]) ?>
                                </div>
                            </div>
                            <?php $form = ActiveForm::begin(['id' => 'login-form', "options" => ["class" => "m-t"] ]) ?>
                                <?php if($model->scenario === 'e'): ?>
                                    <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Ingresa tu correo electrónico', 'autofocus' => true])->label(false) ?>

                                <?php elseif($model->scenario === 'u'): ?>
                                    <?= $form->field($model, 'username')->textInput(['placeholder' => 'Ingresa tu nombre de usuario', 'autofocus' => true])->label(false) ?>

                                <?php else: ?>
                                    <?= $form->field($model, 'username')->textInput(['placeholder' => 'Ingresa tu correo o nombre de usuario', 'autofocus' => true])->label(false) ?>

                                <?php endif ?>

                                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Ingresa tu contraseña'])->label(false) ?>

                           <div class="" style="display: flex; justify-content: space-between; align-items: center; ">
                            <div style="display: flex; align-items: center;">
                            <?= Html::activeCheckbox($model, 'rememberMe', [
                                'label' => null, // quitamos el label automático
                                'class' => 'magic-checkbox',
                                'uncheck' => null
                            ]) ?>
                             <label for="loginform-rememberme" style="color: #0369a1; margin-left: 8px;">Recuérdame</label>
                            </div>
                            <?= Html::a('¿Olvidaste tu contraseña?', ['/admin/user/request-password-reset'], [
                                'class' => 'btn-link mar-rgt',
                                'style' => 'color: #0369a1; margin: 20px 0; ;'
                            ]) ?>
                                     <?php //= Html::a('Registrate', ['/sucursal/user/signup'], ['class' => 'btn-link mar-lft']) ?>
                            </div>

                              <?= Html::submitButton('Iniciar sesión',
                               [
                                'class' => 'btn btn-primary btn-lg btn-block',
                                'name' => 'login-button',
                                'style' => 'background-color: #0b4970; border-color: #0b4970; color: white; transition: background-color 0.3s ease, border-color 0.3s ease; margin: 10px 0 20px;',
                                'onmouseover' => "this.style.backgroundColor='#0369a1'; this.style.borderColor='#0369a1';",
                                'onmouseout' => "this.style.backgroundColor='#0b4970'; this.style.borderColor='#0b4970';"
                                ]) 
                               ?>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
