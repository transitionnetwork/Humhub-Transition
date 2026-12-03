<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\widgets;

use humhub\components\table\DataTable;
use humhub\modules\transition\components\ConversationTable as ConversationTableDefinition;
use humhub\widgets\DataTableWidget;
use Yii;

/**
 * The administration's table of all mail conversations as a `<data-table>` island
 * ({@see ConversationTableDefinition}), fed by `GET /api/v2/transition/conversation`.
 *
 * @since 3.0.0
 */
class ConversationTable extends DataTableWidget
{
    public const TABLE_ID = 'transition-conversations';

    /**
     * @inheritdoc
     */
    public string $tableId = self::TABLE_ID;

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();
        $this->title = Yii::t('TransitionModule.config', 'Conversations');
    }

    /**
     * @inheritdoc
     */
    protected function createTable(): DataTable
    {
        return Yii::createObject(ConversationTableDefinition::class);
    }

    /**
     * @inheritdoc
     */
    protected function getUrl(): string|array
    {
        return ['/transition/api/conversation/index'];
    }

    /**
     * @inheritdoc
     */
    protected function getLabel(): string
    {
        return Yii::t('TransitionModule.config', 'Conversations');
    }

    /**
     * @inheritdoc
     */
    protected function getCountLabels(): array
    {
        return [
            'one' => Yii::t('TransitionModule.config', '{count} conversation'),
            'other' => Yii::t('TransitionModule.config', '{count} conversations'),
            'range' => Yii::t('TransitionModule.config', '{from}–{to} of {total} conversations'),
        ];
    }
}
