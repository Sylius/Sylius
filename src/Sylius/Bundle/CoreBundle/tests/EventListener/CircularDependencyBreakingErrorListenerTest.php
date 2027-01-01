<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Tests\Sylius\Bundle\CoreBundle\EventListener;

use PHPUnit\Framework\Assert;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\CoreBundle\EventListener\CircularDependencyBreakingErrorListener;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\EventListener\ErrorListener;
use Symfony\Component\HttpKernel\HttpKernelInterface;

#[AllowMockObjectsWithoutExpectations]
final class CircularDependencyBreakingErrorListenerTest extends TestCase
{
    #[Test]
    public function it_breaks_circular_dependencies_in_exceptions(): void
    {
        // Arrange
        $decoratedListener = $this->createMock(ErrorListener::class);
        $listener = new CircularDependencyBreakingErrorListener($decoratedListener);

        $event = $this->createExceptionEvent();

        $secondException = new \Exception('Second');
        $firstException = new \Exception('First', 0, $secondException);
        $this->setPreviousForException($secondException, $firstException);

        $decoratedListener->method('onKernelException')->willThrowException($firstException);

        // Pre-assert
        Assert::assertSame($secondException, $firstException->getPrevious());
        Assert::assertSame($firstException, $secondException->getPrevious());

        // Act
        $throwable = null;

        try {
            $listener->onKernelException($event);
        } catch (\Throwable $throwable) {
        }

        // Assert
        Assert::assertInstanceOf(\Throwable::class, $throwable);
        Assert::assertSame($firstException, $throwable);
        Assert::assertSame($secondException, $firstException->getPrevious());
        Assert::assertNull($secondException->getPrevious());
    }

    #[Test]
    public function it_breaks_more_complex_circular_dependencies_in_exceptions(): void
    {
        // Arrange
        $decoratedListener = $this->createMock(ErrorListener::class);
        $listener = new CircularDependencyBreakingErrorListener($decoratedListener);

        $event = $this->createExceptionEvent();

        $fourthException = new \Exception('Fourth');
        $thirdException = new \Exception('Third', 0, $fourthException);
        $secondException = new \Exception('Second', 0, $thirdException);
        $firstException = new \Exception('First', 0, $secondException);
        $this->setPreviousForException($fourthException, $secondException);

        $decoratedListener->method('onKernelException')->willThrowException($firstException);

        // Pre-assert
        Assert::assertSame($secondException, $firstException->getPrevious());
        Assert::assertSame($thirdException, $secondException->getPrevious());
        Assert::assertSame($fourthException, $thirdException->getPrevious());
        Assert::assertSame($secondException, $fourthException->getPrevious());

        // Act
        $throwable = null;

        try {
            $listener->onKernelException($event);
        } catch (\Throwable $throwable) {
        }

        // Assert
        Assert::assertInstanceOf(\Throwable::class, $throwable);
        Assert::assertSame($firstException, $throwable);
        Assert::assertSame($secondException, $firstException->getPrevious());
        Assert::assertSame($thirdException, $secondException->getPrevious());
        Assert::assertSame($fourthException, $thirdException->getPrevious());
        Assert::assertNull($fourthException->getPrevious());
    }

    #[Test]
    public function it_does_nothing_when_circular_dependencies_are_not_found(): void
    {
        // Arrange
        $decoratedListener = $this->createMock(ErrorListener::class);
        $listener = new CircularDependencyBreakingErrorListener($decoratedListener);

        $event = $this->createExceptionEvent();

        $secondException = new \Exception('Second');
        $firstException = new \Exception('First', 0, $secondException);

        $decoratedListener->method('onKernelException')->willThrowException($firstException);

        // Pre-assert
        Assert::assertSame($secondException, $firstException->getPrevious());
        Assert::assertNull($secondException->getPrevious());

        // Act
        $throwable = null;

        try {
            $listener->onKernelException($event);
        } catch (\Throwable $throwable) {
        }

        // Assert
        Assert::assertInstanceOf(\Throwable::class, $throwable);
        Assert::assertSame($firstException, $throwable);
        Assert::assertSame($secondException, $firstException->getPrevious());
        Assert::assertNull($secondException->getPrevious());
    }

    private function setPreviousForException(\Exception $exception, ?\Exception $previous): void
    {
        $property = new \ReflectionProperty(\Exception::class, 'previous');
        $property->setValue($exception, $previous);
    }

    private function createExceptionEvent(): ExceptionEvent
    {
        $kernel = $this->createMock(HttpKernelInterface::class);
        $exception = new \Exception();

        return new ExceptionEvent($kernel, new Request(), HttpKernelInterface::MAIN_REQUEST, $exception);
    }
}
