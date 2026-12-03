<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\controllers;

use humhub\components\Controller;
use humhub\modules\notification\services\NotificationListService;
use humhub\modules\space\models\Space;
use humhub\modules\user\models\User;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class EmbedController extends Controller
{
    public function actionCalendar()
    {
        return $this->renderPartial('calendar');
    }

    public function actionSpaceStream($url)
    {
        $space = Space::findOne(['url' => $url]);
        if (!$space) {
            throw new NotFoundHttpException('Space not found with URL: ' . $url);
        }
        return $this->renderPartial('spaceStream', ['space' => $space]);
    }

    public function actionProfile($username = null, $email = null)
    {
        $user = null;
        if ($username) {
            $user = User::findOne(['username' => $username]);
        }
        if ($email) {
            $user = User::findOne(['email' => $email]);
        }

        if ($user) {
            Yii::$app->user->setReturnUrl($user->createUrl(null, [], true));
        }

        return $this->renderPartial('profile', [
            'user' => $user,
        ]);
    }

    public function actionMailConversationSidebar()
    {
        if (Yii::$app->user->isGuest) {
            throw new ForbiddenHttpException('You are not allowed to access this page.');
        }
        return $this->renderPartial('mail-conversation-sidebar');
    }

    /**
     * The notification overview of the core (`NotificationOverview` island), without the page layout
     */
    public function actionNotificationOverview()
    {
        if (Yii::$app->user->isGuest) {
            throw new ForbiddenHttpException('You are not allowed to access this page.');
        }

        // As `notification\controllers\OverviewController::actionIndex()`
        $filters = [];
        foreach (Yii::$app->notification->getCategories(Yii::$app->user->getIdentity()) as $category) {
            $filters[] = ['id' => $category->id, 'title' => $category->title];
        }

        return $this->renderPartial('notification-overview', [
            'initial' => (new NotificationListService())->page(NotificationListService::OVERVIEW_PAGE_SIZE),
            'filters' => $filters,
        ]);
    }
}
