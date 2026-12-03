<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\components;

use humhub\components\listing\FilterableList;
use humhub\components\table\ColumnDefinition;
use humhub\components\table\DataTable;
use humhub\components\table\RowAction;
use humhub\modules\admin\permissions\ManageUsers;
use humhub\modules\mail\helpers\Url as MailUrl;
use humhub\modules\mail\models\Message;
use humhub\modules\user\models\User;
use Yii;

/**
 * The administration's table of all mail conversations (Administration › Users › Conversations):
 * the columns, row actions and the list ({@see ConversationList}) of
 * `transition\widgets\ConversationTable` and `GET /api/v2/transition/conversation`.
 *
 * @since 3.0.0
 */
class ConversationTable extends DataTable
{
    /**
     * @inheritdoc
     */
    protected function createList(): FilterableList
    {
        return new ConversationList();
    }

    /**
     * @inheritdoc
     */
    protected function columns(): array
    {
        return [
            new ColumnDefinition('title', ColumnDefinition::TYPE_MAIN, Yii::t('TransitionModule.config', 'Title'), sort: 'title', sortOrder: 100),
            new ColumnDefinition('createdAt', ColumnDefinition::TYPE_DATE, Yii::t('TransitionModule.config', 'Created At'), priority: 2, sort: 'createdAt', sortOrder: 200),
            new ColumnDefinition('createdBy', ColumnDefinition::TYPE_TEXT, Yii::t('TransitionModule.config', 'Created By'), priority: 1, sortOrder: 300),
            new ColumnDefinition('participants', ColumnDefinition::TYPE_TEXT, Yii::t('TransitionModule.config', 'Participants'), priority: 3, sortOrder: 400),
        ];
    }

    /**
     * @inheritdoc
     */
    protected function actions(): array
    {
        return [
            new RowAction(
                'view',
                Yii::t('TransitionModule.config', 'Read the conversation'),
                RowAction::KIND_MODAL,
                static fn(Message $message) => ['/transition/admin/conversation-detail', 'id' => $message->id],
                icon: 'eye',
                sortOrder: 100,
            ),
            new RowAction(
                'open',
                Yii::t('TransitionModule.config', 'Open conversation'),
                RowAction::KIND_LINK,
                static fn(Message $message) => MailUrl::toMessenger($message),
                icon: 'mail',
                sortOrder: 200,
            ),
        ];
    }

    /**
     * @inheritdoc
     */
    protected function cells($model): array
    {
        /** @var Message $model */
        $originator = $model->originator;

        return [
            'title' => [
                'text' => $model->title ?: Yii::t('TransitionModule.config', '(no title)'),
                'subtitle' => Yii::t('TransitionModule.config', '{count, plural, =1{1 participant} other{# participants}}', ['count' => count($model->users)]),
                'icon' => 'messages',
            ],
            'createdAt' => $model->created_at ? [
                'value' => Yii::$app->formatter->asDatetime($model->created_at, 'php:c'),
                'text' => Yii::$app->formatter->asDate($model->created_at),
                'title' => Yii::$app->formatter->asDatetime($model->created_at, 'medium'),
            ] : null,
            'createdBy' => [
                'text' => $originator instanceof User
                    ? $originator->displayName
                    : Yii::t('TransitionModule.config', 'Deleted user'),
            ],
            'participants' => [
                'text' => implode(', ', array_map(static fn(User $user) => $user->displayName, $model->users)),
            ],
        ];
    }

    /**
     * Whether the viewer may see the table: those who may manage users, as the module's admin pages.
     */
    public function canAccess(): bool
    {
        return Yii::$app->user->can(ManageUsers::class);
    }
}
