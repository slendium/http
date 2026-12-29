<?php

namespace Slendium\HttpTests\Message;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Http\Base\FieldSet;
use Slendium\Http\Message\Fields;
use Slendium\Http\ReadOnlyField;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Fields::class)]
final class FieldsTest extends TestCase {

	#[Test]
	public function contains_shouldReturnExpectedResult(): void {
		$fields = new FieldSet([ new ReadOnlyField('content-type', 'text/plain') ]);

		$trueResult = Fields::contains($fields, 'content-type');
		$falseResult = Fields::contains($fields, 'link');

		$this->assertTrue($trueResult);
		$this->assertFalse($falseResult);
	}

	#[Test]
	public function getFirst_shouldReturnExpectedResult(): void {
		$firstContentType = 'text/plain';
		$fields = new FieldSet([
			new ReadOnlyField('content-type', $firstContentType),
			new ReadOnlyField('content-type', 'text/html')
		]);

		$contentTypeResult = Fields::getFirst($fields, 'content-type')?->value;
		$nullResult = Fields::getFirst($fields, 'accept');

		$this->assertSame($firstContentType, $contentTypeResult);
		$this->assertNull($nullResult);
	}

	#[Test]
	public function getAll_shouldReturnExpectedResult_whenFieldExists(): void {
		$fields = new FieldSet([
			new ReadOnlyField('content-type', 'text/plain'),
			new ReadOnlyField('content-type', 'text/html')
		]);

		$result = [ ];
		foreach (Fields::getAll($fields, 'content-type') as $field) {
			$result[] = $field->value;
		}

		$this->assertSame([ 'text/plain', 'text/html' ], $result);
	}

	#[Test]
	public function getAll_shouldReturnEmptyIterable_whenFieldDoesNotExist(): void {
		$fields = new FieldSet([
			new ReadOnlyField('content-type', 'text/plain'),
			new ReadOnlyField('content-type', 'text/html')
		]);

		$result = [ ];
		foreach (Fields::getAll($fields, 'accept') as $field) {
			$result[] = $field->value;
		}

		$this->assertSame([ ], $result);
	}

}
