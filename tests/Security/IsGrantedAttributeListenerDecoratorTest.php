<?php

declare(strict_types=1);

namespace Evyex\SymfonyExtender\Tests\Security;

use Evyex\SymfonyExtender\Security\IsGrantedAttributeListenerDecorator;
use Evyex\SymfonyExtender\Tests\TestKernel;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestPayloadValueResolver;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * @internal
 */
#[CoversClass(IsGrantedAttributeListenerDecorator::class)]
class IsGrantedAttributeListenerDecoratorTest extends KernelTestCase
{
    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
    }

    public function testDecorates(): void
    {
        $service = self::getContainer()->get('controller.is_granted_attribute_listener');
        $this->assertInstanceOf(IsGrantedAttributeListenerDecorator::class, $service);
        $this->assertArrayHasKey(KernelEvents::CONTROLLER_ARGUMENTS, $service::getSubscribedEvents());
        $this->assertSame(-10200, $this->getPriority($service::class));
    }

    public function testRunsAfterTheRequestPayloadIsMapped(): void
    {
        $this->assertLessThan(
            $this->getPriority(RequestPayloadValueResolver::class),
            $this->getPriority(IsGrantedAttributeListenerDecorator::class)
        );
    }

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    /**
     * @param class-string<EventSubscriberInterface> $service
     */
    private function getPriority(string $service): int
    {
        return $service::getSubscribedEvents()[KernelEvents::CONTROLLER_ARGUMENTS]['priority'];
    }
}
