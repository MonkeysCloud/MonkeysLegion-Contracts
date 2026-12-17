<?php

declare(strict_types=1);

namespace MonkeysLegion\Contracts\Tests\Unit;

use MonkeysLegion\Contracts\AbstractServiceProvider;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

final class AbstractServiceProviderTest extends TestCase
{
    public function testProvidesReturnsDefinitionKeysWithoutResolvingFactories(): void
    {
        $provider = new class extends AbstractServiceProvider {
            public function getDefinitions(): array
            {
                return [
                    'catalog.reader' => static fn () => throw new \LogicException('Factory must not run'),
                    'catalog.formatter' => new \stdClass(),
                ];
            }
        };

        self::assertSame(['catalog.reader', 'catalog.formatter'], $provider->provides());
    }

    public function testDefaultProviderLoadsInAllContextsWithoutDeferringOrUsingContainerAtBoot(): void
    {
        $provider = new class extends AbstractServiceProvider {
            public function getDefinitions(): array
            {
                return [];
            }
        };
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->never())->method('get');
        $container->expects($this->never())->method('has');

        self::assertSame('all', $provider->context());
        self::assertFalse($provider->isDeferred());
        self::assertSame([], $provider->provides());
        $provider->boot($container);
    }
}
