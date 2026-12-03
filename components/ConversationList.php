<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\components;

use humhub\components\listing\FilterableList;
use humhub\components\listing\filters\SearchFilter;
use humhub\components\listing\ListBuilder;
use humhub\components\listing\ListContext;
use humhub\components\listing\QueryListBuilder;
use humhub\modules\mail\models\Message;
use Yii;

/**
 * The mail conversations of the administration's conversation table ({@see ConversationTable},
 * `GET /api/v2/transition/conversation`), narrowed by a search in the title (`q`), newest first,
 * or in the order of a column (`sort`: `title`, `createdAt`, each also descending with a leading `-`).
 *
 * @since 3.0.0
 */
class ConversationList extends FilterableList
{
    /**
     * The sortable columns by sort key.
     */
    private const SORT_COLUMNS = [
        'title' => 'message.title',
        'createdAt' => 'message.created_at',
    ];

    /**
     * @inheritdoc
     */
    protected function filters(): array
    {
        return [
            new SearchFilter(
                'q',
                apply: static fn(QueryListBuilder $list, string $keywords) => $list->query()->andWhere(['like', 'message.title', $keywords]),
                definition: [
                    'label' => Yii::t('TransitionModule.config', 'Search'),
                    'placeholder' => Yii::t('TransitionModule.config', 'Title'),
                    'sortOrder' => 100,
                ],
            ),
        ];
    }

    /**
     * @inheritdoc
     */
    protected function sorts(): array
    {
        // Accepted, not offered in a sort select: the table's column headers sort.
        $sorts = [];
        foreach (array_keys(self::SORT_COLUMNS) as $key) {
            $sorts[$key] = null;
            $sorts['-' . $key] = null;
        }

        return $sorts;
    }

    /**
     * @inheritdoc
     */
    protected function createBuilder(ListContext $context): ListBuilder
    {
        return new QueryListBuilder(Message::find()->with(['originator', 'users']));
    }

    /**
     * @inheritdoc
     */
    protected function finalize(ListBuilder $builder, array $values, ListContext $context): void
    {
        /** @var QueryListBuilder $builder */
        $sort = (string)$this->value($values, self::SORT_PARAM);
        if ($sort !== '' && $this->applySortCallback($builder, $sort, $context)) {
            return;
        }

        $column = self::SORT_COLUMNS[ltrim($sort, '-')] ?? null;
        if ($column === null) {
            $builder->query()->orderBy(['message.created_at' => SORT_DESC, 'message.id' => SORT_DESC]);
            return;
        }

        $builder->sortBy([$column], str_starts_with($sort, '-'), 'message.id');
    }
}
