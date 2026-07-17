<?php declare(strict_types = 1);

namespace WpOop\Containers\UnitTest;

use Brain\Monkey\Functions;
use WpOop\Containers\Sites as TestSubject;
use WpOop\Containers\TestHelpers\ComponentMockeryTrait;
use Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Container\NotFoundExceptionInterface;
use function Brain\Monkey\setUp;
use function Brain\Monkey\tearDown;

class SitesTest extends TestCase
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
     * @param array $dependencies
     * @return MockObject&TestSubject
     * @throws Exception
     */
    protected function createSubject(array $dependencies, ?array $methods = null): MockObject&TestSubject
    {
        /** @var MockObject&TestSubject $mock */
        $mock = $this->createMockBuilder(TestSubject::class, $methods, $dependencies)
            ->getMock();

        return $mock;
    }

    /**
     * Tests that entries are correctly returned if they exist.
     *
     * @throws Exception If problem testing.
     */
    public function testGet(): void
    {
        $this->start();

        {
            $siteId = rand(1, 9);
            $site = $this->createWpSite($siteId);
            $subject = $this->createSubject([]);
            $fnGetSites = Functions\expect('get_site');
            $fnGetSites->times(1)
                ->with($siteId)
                ->andReturn($site);
        }

        {
            $result = $subject->get((string) $siteId);
        }

        {
            $this->assertSame($site, $result, 'Wrong site retrieved');
        }

        $this->stop();
    }

    /**
     * Tests that the correct exception is thrown if entry doesn't exist.
     *
     * @throws Exception If problem testing.
     */
    public function testGetNotFound(): void
    {
        $this->start();

        {
            $siteId = rand(1, 9);
            $subject = $this->createSubject([]);
            $fnGetSites = Functions\expect('get_site');
            $fnGetSites->times(1)
                ->with($siteId)
                ->andReturn(false);
        }

        {
            $this->expectException('Psr\Container\NotFoundExceptionInterface');
            $subject->get((string) $siteId);
        }

        $this->stop();
    }

    /**
     * Tests that absence is correctly determined.
     *
     * @throws Exception If problem testing.
     */
    public function testHasFalse(): void
    {
        $this->start();

        {
            $siteId = rand(1, 9);
            $subject = $this->createSubject([], ['get']);

            $subject->expects($this->exactly(1))
                ->method('get')
                ->with($siteId)
                ->willThrowException(
                    new class (sprintf('Could not find site #%1$d', $siteId))
                        extends Exception
                        implements NotFoundExceptionInterface {

});
        }

        {
            $result = $subject->has((string) $siteId);
        }

        {
            $this->assertFalse($result, 'Wrongly determined having');
        }

        $this->stop();
    }

    /**
     * Tests that presence is correctly determined.
     *
     * @throws Exception If problem testing.
     */
    public function testHasTrue(): void
    {
        $this->start();

        {
            $siteId = rand(1, 9);
            $site = $this->createWpSite($siteId);
            $subject = $this->createSubject([], ['get']);

            $subject->expects($this->exactly(1))
                ->method('get')
                ->with($siteId)
                ->willReturn($site);
        }

        {
            $result = $subject->has((string) $siteId);
        }

        {
            $this->assertTrue($result, 'Wrongly determined not having');
        }

        $this->stop();
    }

}
