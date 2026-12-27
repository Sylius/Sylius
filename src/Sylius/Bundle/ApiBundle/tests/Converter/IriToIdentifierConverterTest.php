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

namespace Tests\Sylius\Bundle\ApiBundle\Converter;

use ApiPlatform\Metadata\Exception\InvalidArgumentException;
use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Resource\Factory\ResourceMetadataCollectionFactoryInterface;
use ApiPlatform\Metadata\UriVariablesConverterInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\ApiBundle\Command\Catalog\AddProductReview;
use Sylius\Bundle\ApiBundle\Converter\IriToIdentifierConverter;
use Sylius\Bundle\ApiBundle\Converter\IriToIdentifierConverterInterface;
use Sylius\Bundle\ApiBundle\Exception\NoRouteMatchesException as ApiRouteNotFoundException;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\Routing\Exception\RouteNotFoundException as SymfonyRouteNotFoundException;
use Symfony\Component\Routing\RouterInterface;

#[AllowMockObjectsWithoutExpectations]
final class IriToIdentifierConverterTest extends TestCase
{
    private MockObject&RouterInterface $router;

    private Stub&ResourceMetadataCollectionFactoryInterface $metadataFactory;

    private MockObject&UriVariablesConverterInterface $uriVariablesConverter;

    private IriToIdentifierConverterInterface $converter;

    protected function setUp(): void
    {
        $this->router = $this->createMock(RouterInterface::class);
        $this->metadataFactory = $this->createStub(ResourceMetadataCollectionFactoryInterface::class);
        $this->uriVariablesConverter = $this->createMock(UriVariablesConverterInterface::class);

        $this->converter = new IriToIdentifierConverter(
            $this->router,
            $this->metadataFactory,
            $this->uriVariablesConverter,
        );
    }

    #[DataProvider('invalidIdentifierValues')]
    #[Test]
    public function it_treats_non_string_values_as_not_identifiers(mixed $invalidValue): void
    {
        $this->router
            ->expects($this->never())
            ->method('match');

        $this->assertFalse($this->converter->isIdentifier($invalidValue));
    }

    #[Test]
    public function it_treats_not_matched_strings_as_not_identifiers(): void
    {
        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('test')
            ->willThrowException(new SymfonyRouteNotFoundException());

        $this->assertFalse($this->converter->isIdentifier('test'));
    }

    #[Test]
    public function it_treats_strings_rejected_as_bad_requests_as_not_identifiers(): void
    {
        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('Wipes(packof100):great')
            ->willThrowException(new BadRequestException('Invalid URI: Scheme is malformed.'));

        $this->assertFalse($this->converter->isIdentifier('Wipes (pack of 100) : great'));
    }

    #[Test]
    public function it_treats_strings_matched_on_routes_with_no_resource_class_parameter_as_not_identifiers(): void
    {
        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('test')
            ->willReturn([]);

        $this->assertFalse($this->converter->isIdentifier('test'));
    }

    #[Test]
    public function it_treats_strings_matched_on_routes_with_resource_class_parameter_as_identifiers(): void
    {
        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('test')
            ->willReturn([
                '_api_resource_class' => 'test',
            ]);

        $this->assertTrue($this->converter->isIdentifier('test'));
    }

    #[DataProvider('unicodeUrlValues')]
    #[Test]
    public function it_sanitizes_url_before_matching_for_various_characters(string $rawUrl): void
    {
        $sanitized = filter_var($rawUrl, \FILTER_SANITIZE_URL);
        $this->router
            ->expects($this->once())
            ->method('match')
            ->with($sanitized)
            ->willReturn(['_api_resource_class' => 'test']);

        $this->assertTrue($this->converter->isIdentifier($rawUrl));
    }

    #[DataProvider('invalidUrlValues')]
    #[Test]
    public function it_treats_sanitized_invalid_strings_as_not_identifiers(string $rawUrl): void
    {
        $sanitized = filter_var($rawUrl, \FILTER_SANITIZE_URL);

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with($sanitized)
            ->willThrowException(new SymfonyRouteNotFoundException());

        $this->assertFalse($this->converter->isIdentifier($rawUrl));
    }

    #[Test]
    public function it_accepts_url_sanitized_to_a_valid_route(): void
    {
        $rawUrl = "api/v2/produc\nts/2";
        $sanitized = filter_var($rawUrl, \FILTER_SANITIZE_URL);

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with($sanitized)
            ->willReturn(['_api_resource_class' => 'test']);

        $this->assertTrue($this->converter->isIdentifier($rawUrl));
    }

    #[Test]
    public function it_rejects_url_sanitized_but_not_matched(): void
    {
        $rawUrl = "api/v2/produc\nts/3";
        $sanitized = filter_var($rawUrl, \FILTER_SANITIZE_URL);

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with($sanitized)
            ->willThrowException(new SymfonyRouteNotFoundException());

        $this->assertFalse($this->converter->isIdentifier($rawUrl));
    }

    #[Test]
    public function it_throws_invalid_argument_exception_if_no_route_matches(): void
    {
        self::expectException(ApiRouteNotFoundException::class);
        self::expectExceptionMessage('No route matches "/users/3".');

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('/users/3')
            ->willThrowException(new SymfonyRouteNotFoundException());

        $this->converter->getIdentifier('/users/3');
    }

    #[Test]
    public function it_throws_invalid_argument_exception_if_parameter_api_resource_class_does_not_exist(): void
    {
        self::expectException(InvalidArgumentException::class);
        self::expectExceptionMessage('No resource associated to "/users/3".');

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('/users/3')
            ->willReturn([
                '_api_operation_name' => 'get',
            ]);

        $this->converter->getIdentifier('/users/3');
    }

    #[Test]
    public function it_throws_invalid_argument_exception_if_parameter_api_operation_name_does_not_exist(): void
    {
        self::expectException(InvalidArgumentException::class);
        self::expectExceptionMessage('No resource associated to "/users/3".');

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('/users/3')
            ->willReturn([
                '_api_resource_class' => AddProductReview::class,
            ]);

        $this->converter->getIdentifier('/users/3');
    }

    #[Test]
    public function it_throws_invalid_argument_exception_if_converter_returns_more_than_one_identifier(): void
    {
        self::expectException(InvalidArgumentException::class);
        self::expectExceptionMessage('IriToIdentifierConverter does not support subresources');

        $operation = $this->createMock(HttpOperation::class);
        $operation
            ->expects($this->any())
            ->method('getClass')
            ->willReturn(AddProductReview::class);

        $operation
            ->expects($this->once())
            ->method('getUriVariables')
            ->willReturn([
                'id' => new Link('id', identifiers: ['id'], compositeIdentifier: true),
                'nextId' => new Link('nextId', identifiers: ['nextId'], compositeIdentifier: true),
            ]);

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('/users/3/nexts/5')
            ->willReturn([
                '_api_resource_class' => AddProductReview::class,
                '_api_operation_name' => 'get',
                'id' => 3,
                'nextId' => 5,
            ]);

        $this->uriVariablesConverter
            ->expects($this->once())
            ->method('convert')
            ->with(
                ['id' => 3, 'nextId' => 5],
                AddProductReview::class,
                $this->anything(),
            )
            ->willReturn(['3', '5']);

        $this->converter->getIdentifier('/users/3/nexts/5', $operation);
    }

    #[Test]
    public function it_gets_identifier(): void
    {
        $operation = $this->createMock(HttpOperation::class);
        $operation
            ->expects($this->any())
            ->method('getClass')
            ->willReturn(AddProductReview::class);

        $operation
            ->expects($this->once())
            ->method('getUriVariables')
            ->willReturn([
                'id' => new Link('id', identifiers: ['id'], compositeIdentifier: true),
            ]);

        $this->router
            ->expects($this->once())
            ->method('match')
            ->with('/users/3')
            ->willReturn([
                '_api_resource_class' => AddProductReview::class,
                '_api_operation_name' => 'get',
                'id' => 3,
            ]);

        $this->uriVariablesConverter
            ->expects($this->once())
            ->method('convert')
            ->with(
                ['id' => 3],
                AddProductReview::class,
                $this->anything(),
            )
            ->willReturn(['3']);

        $this->assertSame('3', $this->converter->getIdentifier('/users/3', $operation));
    }

    public static function invalidIdentifierValues(): iterable
    {
        yield [0];
        yield [0.1];
        yield [null];
        yield [new \stdClass()];
    }

    public static function unicodeUrlValues(): array
    {
        return [
            ['/resource/zażółć'],
            ['/ресурс/кириллица'],
            ['/πόρος/ελληνικά'],
            ['/자원/한국어'],
            ['/tài-nguyên/việt'],
            ['/kaynak/türkçe'],
            ['/مصدر/عربي'],
            ['/资源/中文'],
            ['/リソース/日本語'],
        ];
    }

    public static function invalidUrlValues(): array
    {
        return [
            ['/resource/line\nbreak'],
            ['/resource/\r\tcontrol'],
            ['<script>alert("x")</script>'],
            ['lorem ipsum doros sit amet \n dolor sit amet \r\t lorem ipsum \r\n lorem ipsum \0'],
            ['javascript:alert("x")'],
            ['http://example.com/ bad space'],
            ['/incomplete/%zz'],
        ];
    }
}
