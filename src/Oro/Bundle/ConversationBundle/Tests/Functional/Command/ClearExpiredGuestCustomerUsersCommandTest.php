<?php

declare(strict_types=1);

namespace Oro\Bundle\ConversationBundle\Tests\Functional\Command;

use Oro\Bundle\ConfigBundle\Tests\Functional\Traits\ConfigManagerAwareTestTrait;
use Oro\Bundle\ConversationBundle\Tests\Functional\DataFixtures\LoadExpiredGuestCustomerUserConversationData;
use Oro\Bundle\CustomerBundle\Entity\CustomerUser;
use Oro\Bundle\CustomerBundle\Tests\Functional\DataFixtures\LoadExpiredGuestCustomerUsersData;
use Oro\Bundle\TestFrameworkBundle\Test\WebTestCase;

/**
 * @dbIsolationPerTest
 */
final class ClearExpiredGuestCustomerUsersCommandTest extends WebTestCase
{
    use ConfigManagerAwareTestTrait;

    #[\Override]
    protected function setUp(): void
    {
        $this->initClient();
        $this->loadFixtures([LoadExpiredGuestCustomerUserConversationData::class]);
        // the CRON command is disabled by default
        $this->setConfigValue('oro_customer.clear_expired_guest_customer_users_enabled', true);
    }

    #[\Override]
    protected function tearDown(): void
    {
        $this->restoreConfigValues();
        parent::tearDown();
    }

    public function testShouldKeepExpiredGuestCustomerUserWithConversation(): void
    {
        $guest = $this->getReference(LoadExpiredGuestCustomerUsersData::GUEST);

        $result = $this->runCommand('oro:cron:customer-user:clear-expired-guests');
        self::assertStringContainsString('Clear expired guest customer users completed', $result);

        $em = self::getContainer()->get('doctrine')->getManagerForClass(CustomerUser::class);
        $em->clear();

        self::assertNotNull($em->find(CustomerUser::class, $guest->getId()));
    }
}
