<?php

namespace WpOop\Containers\FuncTest\Options;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use WpOop\Containers\Options\SiteMeta as TestSubject;
use WpOop\Containers\TestHelpers\ComponentMockeryTrait;
use Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use function Brain\Monkey\setUp;
use function Brain\Monkey\tearDown;

class SiteMetaTest extends TestCase
{

    use ComponentMockeryTrait;

    protected function start(): void
    {
        setUp();
    }

    protected function stop(): void
    {
        tearDown();
    }

    /**
     * Creates a new instance of the test subject.
     *
     * @param array $dependencies A list of constructor args.
     * @param ?array<string> $methods The names of methods to mock in the subject.
     * @return MockObject&TestSubject The new instance.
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
     * Tests whether the container correctly determines having an item.
     *
     * @throws Exception If problem testing.
     */
    public function testHasTrue(): void
    {
        $this->start();

        {
            $siteId = rand(1, 99);
            $optionName = uniqid('option-name');
            $optionValue = uniqid('option-value');
            $default = uniqid('default');
            $subject = $this->createSubject(
                [$siteId, $default],
                null
            );
            $fnGetNetworkOption = Functions\expect('get_site_meta')
                ->times(1)
                ->with($siteId, $optionName, false)
                ->andReturn($optionValue);
        }

        {
            $result = $subject->has($optionName);
        }

        {
            $this->assertTrue($result, 'Incorrectly determined not having');
        }

        $this->stop();
    }

    /**
     * Tests whether the container correctly determines not having an item.
     *
     * @throws Exception If problem testing.
     */
    public function testHasFalse(): void
    {
        $this->start();

        {
            $siteId = rand(1, 99);
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$siteId],
                null
            );
            $fnGetNetworkOption = Functions\expect('get_site_meta')
                ->times(1)
                ->with($siteId, $optionName, false)
                ->andReturn(null);
        }

        {
            $result = $subject->has($optionName);
        }

        {
            $this->assertFalse($result, 'Incorrectly determined having');
        }

        $this->stop();
    }

    /**
     * Provides sets of values for site meta.
     *
     * @return array[] The values.
     */
    public static function optionValuesProvider(): array
    {
        $array = self::createArray(rand(1, 9), function (int $index) {
            return uniqid(sprintf('element%1$d', $index));
        });
        $object = (object) self::createArray(
            rand(1, 9),
            function (int $index) {
                return uniqid(sprintf('element-%1$d-', $index));
            },
            function (int $index) {
                return uniqid(sprintf('key-%1$d-', $index));
            }
        );
        return [
            [uniqid('option-value')],
            [rand(0, 99)],
            [$array],
            [$object]
        ];
    }

    /**
     * Tests that the subject will correctly return the existing values.
     *
     * @param mixed $value The value to test for.
     *
     * @throws Exception If problem testing.
     */
    #[DataProvider('optionValuesProvider')]
    public function testGet($optionValue): void
    {
        $this->start();

        {
            $siteId = rand(1, 99);
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$siteId],
                null
            );
            $fnGetNetworkOption = Functions\expect('get_site_meta')
                ->times(1)
                ->with($siteId, $optionName, false)
                ->andReturn($optionValue);
        }

        {
            $result = $subject->get($optionName);
        }

        {
            $this->assertEquals($optionValue, $result, 'Incorrectly retrieved result');
        }

        $this->stop();
    }

    /**
     * Tests that the subject throws correctly when trying to get a non-existing key.
     *
     * @throws Exception If problem testing.
     */
    public function testGetNotFound(): void
    {
        $this->start();

        {
            $siteId = rand(1, 99);
            $optionName = uniqid('option-name');
            $optionValue = uniqid('option-value');
            $subject = $this->createSubject(
                [$siteId],
                null
            );
            $fnGetNetworkOption = Functions\expect('get_site_meta')
                ->times(1)
                ->with($siteId, $optionName, false)
                ->andReturn(null);
            $this->expectException(NotFoundExceptionInterface::class);
        }

        {
            $result = $subject->get($optionName);
        }

        {
            $this->assertEquals($optionValue, $result, 'Incorrectly retrieved result');
        }

        $this->stop();
    }

    /**
     * Tests that values can be set correctly.
     *
     * @param mixed $optionValue The option value to test.
     *
     * @throws Exception If problem testing.
     */
    #[DataProvider('optionValuesProvider')]
    #[DoesNotPerformAssertions]
    public function testSet($optionValue): void
    {
        {
            $siteId = rand(1, 99);
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$siteId],
                null
            );
            $fnUpdateNetworkOption = Functions\expect('update_site_meta')
                ->times(1)
                ->with($siteId, $optionName, $optionValue)
                ->andReturn(true);
        }

        {
            $subject->set($optionName, $optionValue);
        }

        {
            // No exception means success
        }
    }

    /**
     * Tests that values can be set correctly when the set value is the same as already existing.
     *
     * @param mixed $optionValue The option value to test.
     *
     * @throws Exception If problem testing.
     */
    #[DataProvider('optionValuesProvider')]
    #[DoesNotPerformAssertions]
    public function testSetSame($optionValue): void
    {
        {
            $siteId = rand(1, 99);
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$siteId],
                null
            );
            $fnUpdateNetworkOption = Functions\expect('update_site_meta')
                ->times(1)
                ->with($siteId, $optionName, $optionValue)
                ->andReturn(false);
            $fnGetNetworkOption = Functions\expect('get_site_meta')
                ->times(1)
                ->with($siteId, $optionName, false)
                ->andReturn($optionValue);
        }

        {
            $subject->set($optionName, $optionValue);
        }

        {
            // No exception means success
        }
    }

    /**
     * Tests that the correct exception is thrown when a value cannot be set.
     *
     * @throws Exception If problem testing.
     */
    public function testSetFailure(): void
    {
        {
            $siteId = rand(1, 99);
            $optionName = uniqid('option-name');
            $optionValue = uniqid('option-value');
            $subject = $this->createSubject(
                [$siteId],
                null
            );
            $fnUpdateNetworkOption = Functions\expect('update_site_meta')
                ->times(1)
                ->with($siteId, $optionName, $optionValue)
                ->andReturn(false);
            $fnGetNetworkOption = Functions\expect('get_site_meta')
                ->times(1)
                ->with($siteId, $optionName, false)
                ->andReturn(uniqid('different-value'));
            $this->expectException(ContainerExceptionInterface::class);
        }

        {
            $subject->set($optionName, $optionValue);
        }

        {
            // No exception means failure
        }
    }

    /**
     * Tests whether subject correctly deletes an existing key.
     *
     * @throws Exception If problem testing.
     */
    #[DoesNotPerformAssertions]
    public function testUnset(): void
    {
        {
            $blogId = rand(1, 99);
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$blogId],
                null
            );
            $fnDeleteNetworkOption = Functions\expect('delete_site_meta')
                ->times(1)
                ->with($blogId, $optionName)
                ->andReturn(true);
        }

        {
            $subject->unset($optionName);
        }

        {
            // No exception means success
        }
    }

    /**
     * Tests that the subject correctly fails when unable to delete a key.
     *
     * @throws Exception If problem testing.
     */
    public function testUnsetFailure(): void
    {
        $this->start();

        {
            $blogId = rand(1, 99);
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$blogId],
                null
            );
            $fnDeleteNetworkOption = Functions\expect('delete_site_meta')
                ->times(1)
                ->with($blogId, $optionName)
                ->andReturn(false);
        }

        {
            $this->expectException(ContainerExceptionInterface::class);
            $subject->unset($optionName);
        }

        {
            // Exception means success
        }

        $this->stop();
    }
}
