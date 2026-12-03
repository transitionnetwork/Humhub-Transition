<?php
/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

use humhub\components\View;
use humhub\modules\transition\widgets\ConversationTable;
use humhub\widgets\ContentCard;

/**
 * @var View $this
 */

// The table island is a content card of its own
ContentCard::markRendered($this);
?>
<?= ConversationTable::widget() ?>
