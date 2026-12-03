<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\controllers\api;

use humhub\components\api\DataTableController;
use humhub\components\table\DataTable;
use humhub\modules\transition\components\ConversationTable;
use Yii;

/**
 * The rows of the administration's conversation table: `GET transition/conversation` answers the
 * {@see ConversationTable} rows of the conversations of `ConversationList` (its filters and sorts as
 * query parameters) in the paginated envelope.
 *
 * For those who may manage users ({@see ConversationTable::canAccess()}).
 *
 * @since 3.0.0
 */
class ConversationController extends DataTableController
{
    /**
     * @inheritdoc
     */
    protected bool $administration = true;

    /**
     * @inheritdoc
     */
    protected function createTable(): DataTable
    {
        return Yii::createObject(ConversationTable::class);
    }
}
