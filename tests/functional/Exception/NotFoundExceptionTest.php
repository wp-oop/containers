<?php declare(strict_types = 1);

namespace WpOop\Containers\FuncTest\Exception;

use WpOop\Containers\Exception\NotFoundException as TestSubject;
use WpOop\Containers\TestHelpers\ComponentMockeryTrait;
use Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Tests {@see TestSubject}.
 *
 * @package WpOop\Containers
 */
class NotFoundExceptionTest extends TestCase
{

    use ComponentMockeryTrait;

    /**
     * Creates a new instance of the test subject.
     *
     * @param array $dependencies A list of constructor args.
     * @param ?array<string> $methods A list of method names to mock.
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
     * Tests that the instance is created correctly, and getters work as expected.`
     *
     * @throws Exception If problem testing.
     */
    public function testConstructorAndGetContainer(): void
    {
        {
            $message = uniqid('message');
            $code = rand(1, 99);
            $prev = new Exception(uniqid('inner-message'));
            $container = $this->createContainer([]);
            $dataKey = uniqid('data-key');

            $subject = $this->createSubject([$dataKey, $message, $code, $prev, $container,], null);
        }

        {
            try {
                throw $subject;
            } catch (TestSubject $e) {
                $this->assertSame($message, $e->getMessage(), 'Wrong message');
                $this->assertSame($code, $e->getCode(), 'Wrong code');
                $this->assertSame($prev, $e->getPrevious(), 'Wrong previous exception');
                $this->assertSame($container, $e->getContainer(), 'Wrong container');
                $this->assertSame($dataKey, $e->getDataKey(), 'Wrong data key');
            }
        }
    }

}
