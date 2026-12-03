<?php
/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

/**
 * @var $this View
 * @var $initial array the first page of notifications, see NotificationListService
 * @var $filters array [{id, title}] the notification categories that can be filtered by
 */

use humhub\assets\AppAsset;
use humhub\components\View;
use humhub\modules\cleanTheme\assets\CleanThemeAsset;
use humhub\modules\notification\assets\NotificationVueAsset;
use humhub\modules\notification\services\NotificationListService;
use humhub\widgets\Icon;
use humhub\widgets\VueComponent;
use yii\helpers\Url;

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

    <div class="container">
        <?= VueComponent::widget([
            'name' => 'NotificationOverview',
            'assetBundle' => NotificationVueAsset::class,
            'props' => [
                'initial' => $initial,
                'filters' => $filters,
                'pageSize' => NotificationListService::OVERVIEW_PAGE_SIZE,
                'settingsUrl' => Url::to(['/notification/user']),
                'icons' => [
                    'all' => Icon::get('menu-2')->asString(),
                    'unseen' => Icon::get('eye-off')->asString(),
                    'seen' => Icon::get('eye')->asString(),
                ],
            ],
        ]) ?>
    </div>

<?php
$this->endBody();
$this->endPage(true);
