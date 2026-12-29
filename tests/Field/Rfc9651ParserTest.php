<?php

namespace Slendium\HttpTests\Field;

use ArrayAccess;
use Countable;
use DateTimeInterface;
use Traversable;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Http\Field\Parameterized;
use Slendium\Http\Base\ParseException;
use Slendium\Http\Base\Field\Rfc9651Parser;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class Rfc9651ParserTest extends BaseStructuredValueParserTestCase {

	/** @param array<mixed> $expectedValues */
	#[Test, DataProvider('validListCases')]
	public function parseList_shouldReturnExpectedRawValues(string $input, array $expectedValues): void {
		$sut = new Rfc9651Parser;

		$result = self::asArrayWithoutParameters($sut->parseList($input));
		$result = \array_map(
			static fn($value) => $value instanceof DateTimeInterface
				? $value->getTimestamp()
				: $value,
			$result
		);

		$this->assertSame($expectedValues, $result);
	}

	#[Test]
	public function parseList_shouldContainParameters_whenInvokedWithParameters(): void {
		$input = 'token;a=1;b=2;c, (1 2 3); q="9"';
		$sut = new Rfc9651Parser;

		$result = \iterator_to_array($sut->parseList($input));

		foreach ($result as $tuple) {
			$this->assertInstanceOf(Parameterized::class, $tuple);
		}
		// should be the same instances
		$this->assertSame($result[0]->parameters[0], $result[0]->parameters['a']);
		$this->assertSame($result[0]->parameters[1], $result[0]->parameters['b']);
		$this->assertSame($result[0]->parameters[2], $result[0]->parameters['c']);
		$this->assertSame($result[1]->parameters[0], $result[1]->parameters['q']);
	}

	/** @param array<mixed> $expectedAssoc */
	#[Test, DataProvider('validDictionaryCases')]
	public function parseDictionary_shouldReturnExpectedAssoc(string $input, array $expectedAssoc): void {
		$sut = new Rfc9651Parser;

		$result = self::asArrayWithoutParameters($sut->parseDictionary($input));

		$this->assertSame($expectedAssoc, $result);
	}

	/** @param class-string $expectedType */
	#[Test, DataProvider('validItemCases')]
	public function parseItem_shouldReturnExpectedType(string $input, mixed $expectedValue, string $expectedType): void {
		$sut = new Rfc9651Parser;

		$result = $sut->parseItem($input)->data;
		$resultValue = $result->value instanceof DateTimeInterface
			? $result->value->getTimestamp()
			: $result->value;

		$this->assertInstanceOf($expectedType, $result);
		$this->assertSame($expectedValue, $resultValue);
	}

	public static function invalidItemCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '2 1' ];
		yield [ '1234567890123456' ];
		yield [ '1.' ];
		yield [ '1234567890123.456' ];
		yield [ '1234567890.1234' ];
		yield [ '-1234567890123.456' ];
		yield [ 'string "' ];
		yield [ '" string' ];
		yield [ '"valid string with \\ incomplete escape in the middle"' ];
		yield [ '"valid string with incomplete escape at the end\\"' ];
		yield [ '"'.\chr(0x02).'"' ];
		yield [ '"'.\chr(0xff).'"' ];
		yield [ ':UmFuZG9tIGJ5dGVzIP*fmILwn5iC8J+Ygg==:' ]; // contains non base64 char
		yield [ ':UmFuZG9tIGJ5dGVzIPCfmILwn5iC8J+Ygg==' ]; // no ending ':'
		yield [ ':' ]; // no chars, no ending
		yield [ '?' ];
		yield [ '?2' ];
		yield [ '@' ];
		yield [ '@1.0' ];
		yield [ '@.01' ];
		yield [ '@-1.0' ];
		yield [ '@1.' ];
		yield [ '%' ];
		yield [ '%"' ]; // empty, never closed
		yield [ '%"%f"' ]; // incomplete percent encoded char
		yield [ '%"%F0%9F%98%82' ]; // valid, never closed
		yield [ "%\"\x02\"" ]; // control characters not allowed
		yield [ "%\"\xff\"" ]; // char outside of vchar+sp range
		yield [ '%"%xy"' ]; // invalid chars in percent encoding
		yield [ '%"%f0%28%8c%bc"' ]; // invalid unicode, should fail at second octet
		yield [ '%"%f8%a1%a1%a1%a1"' ]; // valid sequence but not unicode
		yield [ '[unknown/type]' ];
	}

	#[Test, DataProvider('invalidItemCases')]
	public function parseItem_shouldThrow_whenInvokedWithInvalidType(string $input): void {
		// Arrange
		$sut = new Rfc9651Parser;

		// Assert
		$this->expectException(ParseException::class);

		// Act
		$sut->parseItem($input);
	}

}
