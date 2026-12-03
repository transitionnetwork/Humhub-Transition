<?php
/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\content\widgets\richtext\RichText;
use humhub\modules\mail\models\Message;
use humhub\modules\mail\models\MessageEntry;
use humhub\modules\user\widgets\Image;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\modal\Modal;
use humhub\widgets\modal\ModalButton;

/**
 * @var View $this
 * @var Message $message
 * @var MessageEntry[] $entries
 * @var string $url
 */
?>

<?php Modal::beginDialog([
    'title' => Html::encode($message->title ?: Yii::t('TransitionModule.config', '(no title)')),
    'size' => Modal::SIZE_LARGE,
    'scrollable' => true,
    'footer' => Button::primary(Yii::t('TransitionModule.config', 'Open conversation'))->link($url)->options(['target' => '_blank'])->pjax(false)
        . ' ' . ModalButton::cancel(Yii::t('base', 'Close')),
]) ?>

    <?php if (empty($entries)): ?>
        <p class="text-body-secondary"><?= Yii::t('TransitionModule.config', 'No messages in this conversation.') ?></p>
    <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($entries as $entry): ?>
                <?php $author = $entry->user; ?>
                <div class="list-group-item px-0 py-2">
                    <div class="d-flex gap-2 align-items-start">
                        <?php if ($author): ?>
                            <?= Image::widget([
                                'user' => $author,
                                'width' => 32,
                                'link' => false,
                                'showTooltip' => true,
                            ]) ?>
                        <?php endif; ?>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <strong><?= $author ? Html::encode($author->displayName) : '<em>' . Yii::t('TransitionModule.config', 'Deleted user') . '</em>' ?></strong>
                                <small class="text-body-secondary"><?= Yii::$app->formatter->asDatetime($entry->created_at, 'medium') ?></small>
                            </div>
                            <div class="markdown-render">
                                <?= RichText::output($entry->content) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php Modal::endDialog() ?>
