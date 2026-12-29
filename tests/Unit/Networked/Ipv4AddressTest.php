<?php

namespace Slendium\HttpTests\Unit\Networked;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Http\Networked\IpAddress;
use Slendium\Http\Networked\Ipv4Address;
use Slendium\Http\Base\ParseException;

/**
 * @internal
 * @phpstan-import-type Ipv4Octets from IpAddress
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(IpAddress::class), CoversClass(Ipv4Address::class)]
final class Ipv4AddressTest extends TestCase {

	public static function octetsAndStrings(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ [ 0, 0, 0, 0 ], '0.0.0.0' ];
		yield [ [ 127, 0, 0, 1 ], '127.0.0.1' ];
		yield [ [ 255, 255, 255, 255 ], '255.255.255.255' ];
	}

	/** @param Ipv4Octets $octets */
	#[Test, DataProvider('octetsAndStrings')]
	public function __toString_shouldMatchStringRepresentation_whenInvoked(array $octets, string $representation): void {
		$sut = IpAddress::V4($octets);

		$result = (string)$sut;

		$this->assertSame($representation, $result);
	}

	/** @param Ipv4Octets $octets */
	#[Test, DataProvider('octetsAndStrings')]
	public function fromString_shouldReturn_whenInvokedWithValidString(array $octets, string $input): void {
		$result = Ipv4Address::fromString($input);

		$this->assertInstanceOf(Ipv4Address::class, $result);
		$this->assertSame($octets, $result->octets);
	}

	public static function invalidStrings(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '' ];
		yield [ '1.1' ];
		yield [ '-1.-1.-1.-1' ];
		yield [ '127.0.0.256' ];
		yield [ '1.0.0.0.1' ];
		yield [ '::ffff' ];
	}

	#[Test, DataProvider('invalidStrings')]
	public function fromString_shouldReturnException_whenInvokedWithInvalidString(string $input): void {
		$result = Ipv4Address::fromString($input);

		$this->assertInstanceOf(ParseException::class, $result);
	}

}
