<?php

declare(strict_types=1);

namespace Oro\Bundle\ConversationBundle\Tests\Functional\DataFixtures;

use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Oro\Bundle\ConversationBundle\Entity\Conversation;
use Oro\Bundle\CustomerBundle\Tests\Functional\DataFixtures\LoadExpiredGuestCustomerUsersData;
use Oro\Bundle\UserBundle\Entity\User;

/**
 * Loads a conversation of an expired guest customer user that has no other related business records.
 */
class LoadExpiredGuestCustomerUserConversationData extends AbstractFixture implements DependentFixtureInterface
{
    #[\Override]
    public function getDependencies(): array
    {
        return [LoadExpiredGuestCustomerUsersData::class];
    }

    #[\Override]
    public function load(ObjectManager $manager): void
    {
        $customerUser = $this->getReference(LoadExpiredGuestCustomerUsersData::GUEST);

        $conversation = new Conversation();
        $conversation->setOwner($manager->getRepository(User::class)->findOneBy([]));
        $conversation->setOrganization($customerUser->getOrganization());
        $conversation->setCustomer($customerUser->getCustomer());
        $conversation->setCustomerUser($customerUser);
        $conversation->setName('expired_guest_customer_user_conversation');
        $manager->persist($conversation);
        $manager->flush();
    }
}
