<?php

/**
 * Transition Movement
 * @link https://github.com/transitionnetwork/Humhub-Transition
 * @license https://github.com/transitionnetwork/Humhub-Transition/blob/main/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [Transition Movement](https://transitionnetwork.org/)
 */

namespace humhub\modules\transition\tests\codeception\unit;

use humhub\modules\transition\controllers\EmbedController;
use humhub\modules\user\models\User;
use tests\codeception\_support\HumHubDbTestCase;
use Yii;

/**
 * The embedded profile (`transition/embed/profile`) is open to guests: it shows only active users whose profile
 * the visitor may see.
 */
class EmbedProfileTest extends HumHubDbTestCase
{
    private function displayNameFound(string $email): string
    {
        return (string)EmbedController::findVisibleUser(null, $email)?->displayName;
    }

    public function testAGuestSeesAProfileVisibleToEveryone(): void
    {
        $user = User::findOne(['username' => 'User1']);
        $user->updateAttributes(['visibility' => User::VISIBILITY_ALL]);

        $this->assertStringContainsString($user->displayName, $this->displayNameFound($user->email));
    }

    public function testAGuestDoesNotSeeAProfileForRegisteredUsersOnly(): void
    {
        $user = User::findOne(['username' => 'User1']);
        $user->updateAttributes(['visibility' => User::VISIBILITY_REGISTERED_ONLY]);

        $this->assertStringNotContainsString($user->displayName, $this->displayNameFound($user->email));
    }

    public function testADisabledUserIsNotShown(): void
    {
        $user = User::findOne(['username' => 'User1']);
        $user->updateAttributes(['visibility' => User::VISIBILITY_ALL, 'status' => User::STATUS_DISABLED]);

        $this->assertStringNotContainsString($user->displayName, $this->displayNameFound($user->email));
    }

    public function testALoggedInUserSeesAProfileForRegisteredUsers(): void
    {
        $user = User::findOne(['username' => 'User1']);
        $user->updateAttributes(['visibility' => User::VISIBILITY_REGISTERED_ONLY]);
        $this->becomeUser('User2');

        $this->assertStringContainsString($user->displayName, $this->displayNameFound($user->email));
    }
}
