<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\tests\codeception\unit;

use humhub\components\listing\ListContext;
use humhub\helpers\ThemeHelper;
use humhub\modules\mail\models\Message;
use humhub\modules\post\models\Post;
use humhub\modules\transition\components\ConversationTable;
use humhub\modules\transition\controllers\api\ConversationController;
use humhub\modules\transition\Events;
use humhub\modules\transition\Module;
use humhub\modules\user\controllers\AccountController;
use humhub\modules\user\models\User;
use humhub\modules\user\widgets\AccountProfileMenu;
use humhub\widgets\menu\DropdownMenu;
use humhub\widgets\menu\MenuLink;
use tests\codeception\_support\HumHubDbTestCase;
use Yii;
use yii\base\ActionEvent;
use yii\base\Event;
use yii\base\InlineAction;
use yii\helpers\Url;

/**
 * The HumHub 1.20 parts of the module: the conversation table of the administration and its endpoint, the hidden
 * "Tags" tab of "My Profile", and the "Report" entry at the top of the content menu.
 */
class TransitionTest extends HumHubDbTestCase
{
    /**
     * @var Message[] the conversations created by a test
     */
    private array $messages = [];

    protected function tearDown(): void
    {
        foreach ($this->messages as $message) {
            Yii::$app->db->createCommand()->delete('user_message', ['message_id' => $message->id])->execute();
            Yii::$app->db->createCommand()->delete('message', ['id' => $message->id])->execute();
        }
        parent::tearDown();
    }

    private function createConversation(string $title, string $createdAt, User ...$participants): Message
    {
        $message = new Message(['title' => $title]);
        $this->assertTrue($message->save());
        Yii::$app->db->createCommand()->update('message', ['created_at' => $createdAt], ['id' => $message->id])->execute();
        foreach ($participants as $i => $participant) {
            $this->assertTrue($message->addRecepient($participant, $i === 0, false));
        }
        $this->messages[] = $message;

        return Message::findOne($message->id);
    }

    public function testUserManagersSeeTheConversationTable(): void
    {
        $this->becomeUser('Admin');
        $this->assertTrue((new ConversationTable())->canAccess());
    }

    public function testUsersDontSeeTheConversationTable(): void
    {
        $this->becomeUser('User2');
        $this->assertFalse((new ConversationTable())->canAccess());
    }

    public function testTheEndpointIsAnAdministrationDataTable(): void
    {
        $this->becomeUser('Admin');
        $controller = new ConversationController('conversation', Yii::$app->getModule('transition'));
        $this->assertInstanceOf(ConversationTable::class, $controller->getTable());
    }

    public function testARowShowsTheConversation(): void
    {
        $this->becomeUser('Admin');
        $user1 = User::findOne(['username' => 'User1']);
        $user2 = User::findOne(['username' => 'User2']);
        $message = $this->createConversation('Transition meeting', '2026-01-02 10:00:00', $user1, $user2);

        $row = (new ConversationTable())->row($message);
        $cells = (array)$row['cells'];

        $this->assertSame($message->id, $row['id']);
        $this->assertSame('Transition meeting', $cells['title']['text']);
        $this->assertSame('2 participants', $cells['title']['subtitle']);
        $this->assertStringStartsWith('2026-01-02', $cells['createdAt']['value']);
        $this->assertStringContainsString($user1->displayName, $cells['participants']['text']);
        $this->assertStringContainsString($user2->displayName, $cells['participants']['text']);
        $this->assertSame(['view', 'open'], array_column($row['actions'], 'id'));
        $this->assertStringContainsString('conversation-detail', $row['actions'][0]['url']);
    }

    public function testTheListSearchesTheTitlesAndSorts(): void
    {
        $this->becomeUser('Admin');
        $user1 = User::findOne(['username' => 'User1']);
        $older = $this->createConversation('Zebra crossing transition', '2026-01-01 10:00:00', $user1);
        $newer = $this->createConversation('Apple orchard transition', '2026-01-03 10:00:00', $user1);
        $this->createConversation('Something else', '2026-01-02 10:00:00', $user1);

        $list = (new ConversationTable())->getList();
        $ids = static fn(array $params) => $list->build($params, ListContext::forCurrentUser())->query()->select('message.id')->column();

        $this->assertSame([$newer->id, $older->id], array_map('intval', $ids(['q' => 'transition'])));
        $this->assertSame([$older->id, $newer->id], array_map('intval', $ids(['q' => 'transition', 'sort' => 'createdAt'])));
        $this->assertSame([$newer->id, $older->id], array_map('intval', $ids(['q' => 'transition', 'sort' => 'title'])));
        $this->assertSame([$older->id, $newer->id], array_map('intval', $ids(['q' => 'transition', 'sort' => '-title'])));
    }

    public function testMyProfileHasNoTagsTab(): void
    {
        $this->becomeUser('User1');
        $menu = new AccountProfileMenu();

        $this->assertNotEmpty($menu->getEntries());
        $this->assertNull($menu->getEntryByUrl(['/user/account/edit-tags']));
    }

    public function testThePageOfTheTagsLeadsToTheProfileForm(): void
    {
        $this->becomeUser('User1');
        $controller = new AccountController('account', Yii::$app->getModule('user'));

        $event = new ActionEvent(new InlineAction('edit-tags', $controller, 'actionEditTags'));
        Events::onAccountControllerBeforeAction($event);
        $this->assertFalse($event->isValid);
        $this->assertSame(Url::to(['/user/account/edit'], true), Yii::$app->response->headers->get('location'));

        $event = new ActionEvent(new InlineAction('edit', $controller, 'actionEdit'));
        Events::onAccountControllerBeforeAction($event);
        $this->assertTrue($event->isValid);
    }

    public function testTheReportEntryIsAtTheTopOfTheContentMenu(): void
    {
        if (!class_exists('humhub\modules\reportcontent\widgets\ReportContentLink')) {
            $this->markTestSkipped('The Report Content module is not installed.');
        }

        $menu = new class extends DropdownMenu {
        };
        $other = new MenuLink(['label' => 'Edit', 'url' => '#', 'sortOrder' => 100]);
        $this->becomeUser('User2');
        $report = Yii::createObject([
            'class' => 'humhub\modules\reportcontent\widgets\ReportContentLink',
            'record' => Post::findOne(1),
            'sortOrder' => 500,
        ]);
        $menu->addEntry($other);
        $menu->addEntry($report);

        Events::onWallEntryControlsRun(new Event(['sender' => $menu]));

        $this->assertSame(0, $report->getSortOrder());
        $this->assertSame($report, $menu->getEntries()[0]);
    }

    public function testTheModuleFindsItsTheme(): void
    {
        $theme = ThemeHelper::getThemeByName(Module::THEME_NAME);
        $this->assertNotNull($theme);
        $this->assertStringStartsWith(Yii::getAlias('@transition'), $theme->getBasePath());
    }
}
