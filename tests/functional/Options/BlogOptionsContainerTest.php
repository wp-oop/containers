<?php

namespace WpOop\Containers\FuncTest\Options;

use Psr\Container\NotFoundExceptionInterface;
use WpOop\Containers\Options\BlogOptionsContainer as TestSubject;
use WpOop\Containers\TestHelpers\ComponentMockeryTrait;
use Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class BlogOptionsContainerTest extends TestCase
{

    use ComponentMockeryTrait;

    /**
     * Creates a new instance of the test subject.
     *
     * @param array $dependencies A list of constructor args.
     * @param ?array<string> $methods The names of methods to mock in the subject.
     *
     * @return MockObject&TestSubject The new instance.
     *
     * @throws Exception If problem creating.
     */
    protected function createSubject(array $dependencies, ?array $methods = null): MockObject&TestSubject
    {
        /** @var MockObject&TestSubject $mock */
        $mock = $this->createMockBuilder(TestSubject::class, $methods, $dependencies)
            ->getMock();

        return $mock;
    }



    /**
     * Tests that the subject can correctly determine having a key.
     *
     * @throws Exception If problem testing.
     */
    public function testHasTrue(): void
    {
        {
            $siteId = rand(1, 99);
            $site = $this->createWpSite($siteId);
            $factory = $this->createCallable(function () {});
            $sitesContainer = $this->createContainer([
                $siteId         => $site,
            ]);
            $subject = $this->createSubject([$factory, $sitesContainer]);
        }

        {
            $result = $subject->has($siteId);
        }

        {
            $this->assertTrue($result, 'Wrongly determined having');
        }
    }

    /**
     * Tests that the subject can correctly determine not having a key.
     *
     * @throws Exception If problem testing.
     */
    public function testHasFalse(): void
    {
        {
            $factory = $this->createCallable(function () {});
            $sitesContainer = $this->createContainer([]);
            $subject = $this->createSubject([$factory, $sitesContainer]);
        }

        {
            $result = $subject->has(uniqid('site-id'));
        }

        {
            $this->assertFalse($result, 'Wrongly determined not having');
        }
    }

    /**
     * Test that retrieving containers from the subject works as expected.
     *
     * @throws Exception If problem testing.
     */
    public function testGet(): void
    {
        {
            $siteId = rand(1, 99);
            $site = $this->createWpSite($siteId);
            $newContainer = $this->createWritableContainer([]);
            $factory = $this->createCallable(function () use ($newContainer) {
                return $newContainer;
            });
            $sitesContainer = $this->createContainer([
                $siteId         => $site,
            ]);
            $subject = $this->createSubject([$factory, $sitesContainer]);

            $factory->expects($this->exactly(1))
                ->method('__invoke')
                ->with($siteId)
                ->willReturn($newContainer);
        }

        {
            $result = $subject->get($siteId);
        }

        {
            $this->assertSame($newContainer, $result, 'Wrong container retrieved');
        }
    }

    /**
     * Test that retrieving a non-existing value from the subject throws as expected.
     *
     * @throws Exception If problem testing.
     */
    public function testGetNotFound(): void
    {
        {
            $factory = $this->createCallable(function () {});
            $sitesContainer = $this->createContainer([]);
            $subject = $this->createSubject([$factory, $sitesContainer]);
        }

        {
            $this->expectException(NotFoundExceptionInterface::class);
            $subject->get(rand(1, 99));
        }

        {
            // No exception means fail
        }
    }
}
