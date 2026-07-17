<?php

namespace WpOop\Containers\TestHelpers;

use Andrew\Proxy;
use Psr\Container\NotFoundExceptionInterface;
use Dhii\Collection\MutableContainerInterface;
use Exception;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Container\ContainerInterface;
use Throwable;

trait ComponentMockeryTrait
{
    /**
     * Creates a new instance of the test subject mock.
     *
     * @param string $className The name of the class to mock.
     * @param ?array<string> $methods The methods to mock.
     * Use `null` to not mock anything. Use empty array to mock everything.
     * @param ?array $dependencies The parameters for the subject constructor.
     * Use `null` to disable the original constructor.
     *
     * @return MockBuilder The new builder.
     *
     * @throws Exception If problem creating.
     */
    protected function createMockBuilder(string $className, ?array $methods = [], ?array $dependencies = null): MockBuilder
    {
        $builder = $this->getMockBuilder($className);

        $builder->onlyMethods($methods ?? []);

        if ($dependencies !== null) {
            $builder->enableOriginalConstructor();
            $builder->setConstructorArgs($dependencies);
        } else {
            $builder->disableOriginalConstructor();
        }

        return $builder;
    }

    /**
     * Creates a new abstract class that extends the specified class while implementing the specified interfaces.
     *
     * @param string $className Name of the class to extend.
     * @param array $interfaceNames List of interface names to implement.
     *
     * @return string The name of the new class.
     *
     * @throws Exception If problem creating.
     * @throws Throwable If problem running.
     */
    protected function createImplementingClass(
        string $className,
        array $interfaceNames = []
    ): string {
        $newClassName = uniqid(sprintf('%1$s_', $className));
        $implements = count($interfaceNames)
            ? 'implements ' . implode(', ', $interfaceNames)
            : '';
        $class = <<<PHP
    abstract class $newClassName extends $className $implements {}
PHP;
        eval($class);

        return $newClassName;
    }

    /**
     * Creates a concrete class that optionally extends another class and implements interfaces.
     *
     * @param string $className Name of the class to create.
     * @param string|null $extendsClass Name of the class to extend, or null.
     * @param array $interfaceNames List of interface names to implement.
     * @param array $properties List of public properties to add.
     *
     * @return string The class name.
     *
     * @throws Exception If problem creating.
     */
    protected function createClass(
        string $className,
        ?string $extendsClass = null,
        array $interfaceNames = [],
        array $properties = []
    ): string {
        if (class_exists($className, false) || interface_exists($className, false)) {
            return $className;
        }

        $extends = $extendsClass ? "extends $extendsClass" : '';
        $implements = count($interfaceNames)
            ? 'implements ' . implode(', ', $interfaceNames)
            : '';
        $propertyDefinitions = '';

        foreach ($properties as $property) {
            $propertyDefinitions .= "    public \$$property;\n";
        }

        $class = <<<PHP
class $className $extends $implements {
$propertyDefinitions
}
PHP;
        eval($class);

        return $className;
    }

    /**
     * Creates a mock WP_Site instance.
     *
     * @param int $id The site/blog ID.
     * @param array|null $methods The methods to mock.
     *
     * @return MockObject The new site.
     *
     * @throws Exception If problem creating.
     */
    protected function createWpSite(int $id, ?array $methods = null): MockObject&\WP_Site
    {
        $className = $this->createClass('WP_Site', null, [], ['blog_id', 'siteId']);
        $site = $this->createMockBuilder($className, $methods)->getMock();
        $site->blog_id = $id;
        $site->siteId = $id;

        return $site;
    }

    /**
     * Creates a new Dhii Container - Not Found exception.
     *
     * @param string $message Error message.
     * @param Throwable|null $previous Inner exception.
     * @param ContainerInterface|null $container The container, if any.
     * @param string|null $dataKey The data key, if any.
     *
     * @return NotFoundExceptionInterface The new exception.
     *
     * @throws Exception If problem creating.
     * @throws Throwable If problem running.
     */
    protected function createNotFoundException(
        string $message,
        ?Throwable $previous = null,
        ?ContainerInterface $container = null,
        ?string $dataKey = null
    ): NotFoundExceptionInterface {
        return new class ($message, $previous, $container, $dataKey) extends Exception implements NotFoundExceptionInterface {
            protected ?ContainerInterface $container;
            protected ?string $dataKey;

            public function __construct(
                string $message,
                ?Throwable $previous,
                ?ContainerInterface $container,
                ?string $dataKey
            ) {
                parent::__construct($message, 0, $previous);
                $this->container = $container;
                $this->dataKey = $dataKey;
            }

            public function getContainer(): ?ContainerInterface
            {
                return $this->container;
            }

            public function getDataKey(): ?string
            {
                return $this->dataKey;
            }
        };
    }

    /**
     * @return callable|MockObject
     *
     * @throws Exception If problem creating.
     */
    protected function createCallable(callable $callable): callable
    {
        static $className = null;

        if (!$className) {
            $className = uniqid('MockInvocable');
        }

        if (!interface_exists($className)) {
            $class = <<<EOL
interface $className
{
    public function __invoke();
}
EOL;
            eval($class);
        }

        $mock = $this->getMockBuilder($className)
            ->onlyMethods(['__invoke'])
            ->getMock();

        $mock->method('__invoke')
            ->willReturnCallback($callable);

        assert(is_callable($mock));

        return $mock;
    }

    /**
     * Creates a new mock container.
     *
     * @param array $services The map of service name to service value.
     *
     * @return ContainerInterface&MockObject The mock container.
     *
     * @throws Exception If problem creating.
     */
    protected function createContainer(array $services = []): ContainerInterface&MockObject
    {
        $mock = $this->createMock(ContainerInterface::class);
        assert($mock instanceof ContainerInterface);

        $mock->method('get')
            ->willReturnCallback(function ($key) use ($services, $mock) {
                if (!isset($services[$key])) {
                    throw $this->createNotFoundException(
                        sprintf('No entry found for key "%1$s"', $key),
                        null,
                        $mock,
                        $key
                    );

                    throw $e;
                }

                return $services[$key];
            });

        return $mock;
    }

    /**
     * Creates a new mock writable container.
     *
     * @param array $services The map of service name to service value.
     *
     * @return MutableContainerInterface&MockObject
     *
     * @throws Exception If problem creating.
     */
    protected function createWritableContainer(array $services = []): MutableContainerInterface&MockObject
    {
        $mock = $this->createMock(MutableContainerInterface::class);
        assert($mock instanceof MutableContainerInterface);

        $mock->method('get')
            ->willReturnCallback(function ($key) use ($services, $mock) {
                if (!isset($services[$key])) {
                    throw $this->createNotFoundException(
                        sprintf('No entry found for key "%1$s"', $key),
                        null,
                        $mock,
                        $key
                    );
                }

                return $services[$key];
            });

        return $mock;
    }

    /**
     * Creates an array.
     *
     * @param int $length The length of the array.
     * @param callable $valueGenerator This generates the values. Called for each index.
     * @param callable|null $keyGenerator This generates the keys. Called for each index.
     * Default: a generator that returns the index. Useful for numeric arrays.
     *
     * @return array The array of specified length, with generated keys and values.
     */
    public static function createArray(int $length, callable $valueGenerator, ?callable $keyGenerator = null)
    {
        $result = [];
        $keyGenerator = $keyGenerator ?? function (int $index) {
            return $index;
        };

        for ($i=0; $i<$length-1; $i++) {
            $key = $keyGenerator($i);
            $value = $valueGenerator($i);
            $result[$key] = $value;
        }

        return $result;
    }

    /**
     * Creates a proxy that allows public access to the object's protected members.
     *
     * @param object $object The object to proxy.
     *
     * @return Proxy the new proxy.
     */
    protected function proxy($object): Proxy
    {
        return new Proxy($object);
    }
}
