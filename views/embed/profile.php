<?php
/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

/**
 * @var $this View
 * @var $user \humhub\modules\user\models\User
 */

use humhub\assets\AppAsset;
use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\cleanTheme\assets\CleanThemeAsset;
use humhub\modules\user\widgets\Image;
use humhub\widgets\bootstrap\Badge;

AppAsset::register($this);
CleanThemeAsset::register($this);

$this->beginPage();
$this->head();
$this->beginBody();
?>

    <style>
        body {
            padding: 1rem !important;
            background-color: transparent;
        }
    </style>

<?php if (!$user) : ?>
    <?= Yii::t('TransitionModule.base', 'No user found on Humhub') ?>
<?php else : ?>

    <a href="<?= $user->createUrl(null, [], true) ?>" class="d-flex">
        <div class="me-3"><?= Image::widget([
            'user' => $user,
            'width' => 60,
            'link' => false,
        ]) ?></div>
        <div class="d-flex flex-column justify-content-between">
            <div class="fw-bold">
                <?= Badge::neutral($user->getDisplayNameSub())->right() ?>
                <?= Html::encode($user->getDisplayName()) ?>
            </div>
            <div class="pb-2">
                <?= Html::encode($user->profile->about) ?>
            </div>
        </div>
    </a>
<?php endif; ?>

<?php
$this->endBody();
$this->endPage(true);
