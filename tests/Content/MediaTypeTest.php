<?php

namespace Slendium\HttpTests\Content;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Http\Base\ParseException;
use Slendium\Http\Content\MediaType;
use Slendium\Http\Content\ReadOnlyMediaType;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(ReadOnlyMediaType::class)]
final class MediaTypeTest extends TestCase {

	#[Test]
	public function fromString_shouldRecognizeFacetAndSyntax(): void {
		$result = ReadOnlyMediaType::fromString('image/x.svg+xml');

		$this->assertInstanceOf(MediaType::class, $result);
		$this->assertSame('image', $result->major->name);
		$this->assertNull($result->major->facet);
		$this->assertNull($result->major->syntax);
		$this->assertSame('svg', $result->minor->name);
		$this->assertSame('x', $result->minor->facet);
		$this->assertSame('xml', $result->minor->syntax);
	}

	#[Test]
	public function fromString_shouldRecognizePlainTypes(): void {
		$result = ReadOnlyMediaType::fromString('application/json');

		$this->assertInstanceOf(MediaType::class, $result);
		$this->assertSame('application', $result->major->name);
		$this->assertSame('json', $result->minor->name);
	}

	/** @return iterable<array{ 0: string }> */
	public static function invalidCases(): iterable {
		yield [ '' ];
		yield [ 'image' ];
		yield [ 'image/' ];
		yield [ 'image/facet+overlaps.syntax' ];
		yield [ 'image/facet.+follows-syntax' ];
		yield [ '/minor-only' ];
		yield [ 'text/plain:illegal-char' ];
		yield [ 'text/_illegal-first-char' ];
		yield [ 'text/.empty-facet' ];
		yield [ 'text/empty-suffix+' ];
	}

	#[Test, DataProvider('invalidCases')]
	public function fromString_shouldReturnException_whenInputInvalid(string $input): void {
		$result = ReadOnlyMediaType::fromString($input);

		$this->assertInstanceOf(ParseException::class, $result);
	}

	#[Test]
	public function __toString_shouldAddSlash(): void {
		$sut = ReadOnlyMediaType::fromNames('text', 'plain');

		$result = (string)$sut;

		$this->assertSame('text/plain', $result);
	}

	#[Test]
	public function __toString_shouldIncludeFacetAndSyntax(): void {
		$sut = ReadOnlyMediaType::fromString('image/x.svg+xml');

		$result = (string)$sut;

		$this->assertSame('image/x.svg+xml', $result);
	}

}
