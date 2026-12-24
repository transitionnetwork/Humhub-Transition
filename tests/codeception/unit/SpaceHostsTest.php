<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\tests\codeception\unit;

use humhub\modules\space\models\Space;
use humhub\modules\transition\helpers\MembershipHelper;
use humhub\modules\transition\Module;
use humhub\modules\user\models\Group;
use humhub\modules\user\models\User;
use tests\codeception\_support\HumHubDbTestCase;
use Yii;

/**
 * The space hosts: a tag per space the user administrates or moderates, and the "Space hosts" group.
 * Fixtures: User2 moderates "Space 3" only.
 */
class SpaceHostsTest extends HumHubDbTestCase
{
    private const HOSTS_GROUP_ID = 3;

    private ?int $previousGroupId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->previousGroupId = $this->getTransitionModule()->spaceHostsGroupId;
        $this->getTransitionModule()->spaceHostsGroupId = self::HOSTS_GROUP_ID;
    }

    protected function tearDown(): void
    {
        $this->getTransitionModule()->spaceHostsGroupId = $this->previousGroupId;
        parent::tearDown();
    }

    private function getTransitionModule(): Module
    {
        return Yii::$app->getModule('transition');
    }

    private function setTags(User $user, array $tags): void
    {
        $user->tagsField = $tags;
        $this->assertTrue($user->save());
    }

    private function storedTags(string $username): array
    {
        $tags = User::findOne(['username' => $username])->getTags();
        sort($tags);

        return $tags;
    }

    public function testAHostGetsTheTagOfTheSpaceAndKeepsItsOtherTags(): void
    {
        $this->setTags(User::findOne(['username' => 'User2']), ['Gardening']);

        MembershipHelper::updateUserTagsAndMembershipToSpaceHostsGroup(User::findOne(['username' => 'User2']));

        $this->assertSame(['Gardening', 'Space 3'], $this->storedTags('User2'));
        $this->assertTrue(Group::findOne(self::HOSTS_GROUP_ID)->isMember(User::findOne(['username' => 'User2'])));
    }

    public function testTheTagToRemoveIsRemoved(): void
    {
        $this->setTags(User::findOne(['username' => 'User2']), ['Gardening', 'Old space name']);

        MembershipHelper::updateUserTagsAndMembershipToSpaceHostsGroup(User::findOne(['username' => 'User2']), 'Old space name');

        $this->assertSame(['Gardening', 'Space 3'], $this->storedTags('User2'));
    }

    public function testRenamingASpaceRenamesTheTagOfItsHosts(): void
    {
        $this->setTags(User::findOne(['username' => 'User2']), ['Gardening']);
        MembershipHelper::updateUserTagsAndMembershipToSpaceHostsGroup(User::findOne(['username' => 'User2']));
        $this->assertSame(['Gardening', 'Space 3'], $this->storedTags('User2'));

        $space = Space::findOne(['name' => 'Space 3']);
        $space->name = 'Space Three';
        $this->assertTrue($space->save());

        $this->assertSame(['Gardening', 'Space Three'], $this->storedTags('User2'));
    }
}
