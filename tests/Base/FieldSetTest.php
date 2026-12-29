<?php

namespace Slendium\HttpTests\Base;

use Exception;
use OutOfBoundsException;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Http\Base\FieldSet;
use Slendium\Http\ReadOnlyField;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class FieldSetTest extends TestCase {

	#[Test]
	public function offsetExists_shouldReturnExpectedResult(): void {
		// Arrange
		$sut = new FieldSet([ new ReadOnlyField('cookie', 'value=a') ]);

		// Act & Assert
		$this->assertTrue(isset($sut['cookie']));
		$this->assertFalse(isset($sut['accept']));
	}

	#[Test]
	public function offsetGet_shouldReturnListWithExpectedResult(): void {
		$field = new ReadOnlyField('cookie', 'value=1');
		$sut = new FieldSet([ $field ]);

		$result = $sut['cookie'];

		$this->assertSame([ $field ], $result);
	}

	/** @return iterable<array{ 0: ?string }> */
	public static function offsetGetThrowCasesOnEmptySet(): iterable {
		yield [ null ];
		yield [ '' ];
		yield [ 'content-type' ];
	}

	#[Test, DataProvider('offsetGetThrowCasesOnEmptySet')]
	public function offsetGet_shouldThrowOutOfBoundsException_whenOffsetInvalid(?string $offset): void {
		// Arrange
		$sut = new FieldSet;

		// Assert
		$this->expectException(OutOfBoundsException::class);

		// Act
		$_ = $sut[$offset];
	}

	#[Test]
	public function offsetSet_shouldOnlySupportAppendOperation(): void {
		// Arrange
		$sut = new FieldSet;
		$field = new ReadOnlyField('cookie', 'value=1');

		// Act
		$sut[] = [ $field ];

		// Assert
		$this->assertSame([ $field ], $sut['cookie']);

		// Assert
		$this->expectException(Exception::class);

		// Act
		$sut['content-type'] = [ new ReadOnlyField('content-type', 'text/plain') ];
	}

	#[Test]
	public function offsetUnset_shouldRemoveAllHeadersWithTheSameName(): void {
		$sut = new FieldSet([
			new ReadOnlyField('link', '<https://example.com/3>; rel="next"'),
			new ReadOnlyField('link', '<https://example.com/1>; rel="prev"')
		]);

		unset($sut['link']);

		$this->assertFalse(isset($sut['link']));
	}

	#[Test]
	public function offsetUnset_shouldThrow_whenOffsetNull(): void {
		// Arrange
		$sut = new FieldSet;

		// Assert
		$this->expectException(Exception::class);

		// Act
		unset($sut[null]);
	}

	#[Test]
	public function getIterator_shouldTraverseAllFields(): void {
		$sut = new FieldSet([
			new ReadOnlyField('link', '<https://example.com/3>; rel="next"'),
			new ReadOnlyField('link', '<https://example.com/1>; rel="prev"'),
			new ReadOnlyField('content-type', 'text/plain')
		]);

		$result = \count(\iterator_to_array($sut, preserve_keys: false));

		$this->assertSame(3, $result);
	}

	#[Test]
	public function replace_shouldRemovePreviousFields(): void {
		$replacementLink = '<https://example.com/1>; rel="prev"';
		$sut = new FieldSet([ new ReadOnlyField('link', '<https://example.com/3>; rel="next"') ]);

		$sut->replace(new ReadOnlyField('link', $replacementLink));

		$this->assertSame($replacementLink, ($sut['link'] ?? [ ])[0]->value);
	}

}
