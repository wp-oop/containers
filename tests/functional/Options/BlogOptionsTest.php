<?php

namespace WpOop\Containers\FuncTest\Options;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use WpOop\Containers\Options\BlogOptions as TestSubject;
use WpOop\Containers\TestHelpers\ComponentMockeryTrait;
use Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use function Brain\Monkey\setUp;
use function Brain\Monkey\tearDown;

class BlogOptionsTest extends TestCase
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
    #[DataProvider('optionValuesProvider')]
    public function testHasTrue($optionValue, $blogId): void
    {
        $this->start();

        {
            $optionName = uniqid('option-name');
            $default = uniqid('default');
            $subject = $this->createSubject(
                [$blogId, $default],
                null
            );
            if ($blogId !== null) {
                $fnGetBlogOption = Functions\expect('get_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $default)
                    ->andReturn($optionValue);
            } else {
                $fnGetBlogOption = Functions\expect('get_option')
                    ->times(1)
                    ->with($optionName, $default)
                    ->andReturn($optionValue);
            }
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
    #[DataProvider('optionValuesProvider')]
    public function testHasFalse($optionValue, $blogId): void
    {
        $this->start();

        {
            $optionName = uniqid('option-name');
            $default = uniqid('default-value');
            $subject = $this->createSubject(
                [$blogId, $default],
                null
            );
            if ($blogId !== null) {
                $fnGetBlogOption = Functions\expect('get_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $default)
                    ->andReturn($default);
            } else {
                $fnGetBlogOption = Functions\expect('get_option')
                    ->times(1)
                    ->with($optionName, $default)
                    ->andReturn($default);
            }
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
     * Provides sets of values for blog options.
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
            [uniqid('option-value'), rand(0, 99), $array, $object],
            [uniqid('option-value'), null, $array, $object],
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
    public function testGet($optionValue, $blogId): void
    {
        {
            $optionName = uniqid('option-name');
            $default = uniqid('default');
            $subject = $this->createSubject(
                [$blogId, $default],
                null
            );

            if ($blogId !== null) {
                $fnGetBlogOption = Functions\expect('get_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $default)
                    ->andReturn($optionValue);
            } else {
                $fnGetBlogOption = Functions\expect('get_option')
                    ->times(1)
                    ->with($optionName, $default)
                    ->andReturn($optionValue);
            }
        }

        {
            $result = $subject->get($optionName);
        }

        {
            $this->assertEquals($optionValue, $result, 'Incorrectly retrieved result');
        }
    }

    /**
     * Tests that the subject throws correctly when trying to get a non-existing key.
     *
     * @throws Exception If problem testing.
     */
    #[DataProvider('optionValuesProvider')]
    public function testGetNotFound($optionValue, $blogId): void
    {
        {
            $optionName = uniqid('option-name');
            $default = uniqid('default');
            $subject = $this->createSubject(
                [$blogId, $default],
                null
            );
            if ($blogId !== null) {
                $fnGetBlogOption = Functions\expect('get_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $default)
                    ->andReturn($default);
            } else {
                $fnGetBlogOption = Functions\expect('get_option')
                    ->times(1)
                    ->with($optionName, $default)
                    ->andReturn($default);
            }
            $this->expectException(NotFoundExceptionInterface::class);
        }

        {
            $result = $subject->get($optionName);
        }

        {
            $this->assertEquals($optionValue, $result, 'Incorrectly retrieved result');
        }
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
    public function testSet($optionValue, $blogId): void
    {
        {
            $optionName = uniqid('option-name');
            $default = uniqid('default');
            $subject = $this->createSubject(
                [$blogId, $default],
                null
            );
            if ($blogId !== null) {
                $fnUpdateBlogOption = Functions\expect('update_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $optionValue)
                    ->andReturn(true);
            } else {
                $fnUpdateBlogOption = Functions\expect('update_option')
                    ->times(1)
                    ->with($optionName, $optionValue)
                    ->andReturn(true);
            }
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
    public function testSetSame($optionValue, $blogId): void
    {
        {
            $optionName = uniqid('option-name');
            $default = uniqid('default');
            $subject = $this->createSubject(
                [$blogId, $default],
                null
            );
            if ($blogId !== null) {
                $fnUpdateBlogOption = Functions\expect('update_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $optionValue)
                    ->andReturn(false);
                $fnGetBlogOption = Functions\expect('get_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $default)
                    ->andReturn($optionValue);
            } else {
                $fnUpdateBlogOption = Functions\expect('update_option')
                    ->times(1)
                    ->with($optionName, $optionValue)
                    ->andReturn(false);
                $fnGetBlogOption = Functions\expect('get_option')
                    ->times(1)
                    ->with($optionName, $default)
                    ->andReturn($optionValue);
            }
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
    #[DataProvider('optionValuesProvider')]
    public function testSetFailure($optionValue, $blogId): void
    {
        {
            $optionName = uniqid('option-name');
            $default = uniqid('default');
            $subject = $this->createSubject(
                [$blogId, $default],
                null
            );
            if ($blogId !== null) {
                $fnUpdateBlogOption = Functions\expect('update_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $optionValue)
                    ->andReturn(false);
                $fnGetBlogOption = Functions\expect('get_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName, $default)
                    ->andReturn(uniqid('different-value'));
            } else {
                $fnUpdateBlogOption = Functions\expect('update_option')
                    ->times(1)
                    ->with($optionName, $optionValue)
                    ->andReturn(false);
                $fnGetBlogOption = Functions\expect('get_option')
                    ->times(1)
                    ->with($optionName, $default)
                    ->andReturn(uniqid('different-value'));
            }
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
    #[DataProvider('optionValuesProvider')]
    #[DoesNotPerformAssertions]
    public function testDelete($optionValue, $blogId): void
    {
        {
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$blogId, uniqid('default-value')],
                null
            );
            if ($blogId !== null) {
                $fnDeleteBlogOption = Functions\expect('delete_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName)
                    ->andReturn(true);
            } else {
                $fnDeleteBlogOption = Functions\expect('delete_option')
                    ->times(1)
                    ->with($optionName)
                    ->andReturn(true);
            }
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
    #[DataProvider('optionValuesProvider')]
    public function testDeleteFailure($optionValue, $blogId): void
    {
        $this->start();

        {
            $optionName = uniqid('option-name');
            $subject = $this->createSubject(
                [$blogId, uniqid('default-value')],
                null
            );
            if ($blogId !== null) {
                $fnDeleteBlogOption = Functions\expect('delete_blog_option')
                    ->times(1)
                    ->with($blogId, $optionName)
                    ->andReturn(false);
            } else {
                $fnDeleteBlogOption = Functions\expect('delete_option')
                    ->times(1)
                    ->with($optionName)
                    ->andReturn(false);
            }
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
