<?php

namespace Slendium\HttpTests\Unit\Networked;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Http\Networked\IpAddress;
use Slendium\Http\Networked\Ipv4Address;
use Slendium\Http\Networked\Ipv6Address;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(IpAddress::class)]
final class IpAddressTest extends TestCase {

	public static function ipv4Versus6DiscriminatorCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '127.0.0.1', Ipv4Address::class ];
		yield [ 'fe80::a10', Ipv6Address::class ];
		yield [ '::ffff:127.0.0.1', Ipv6Address::class ];
	}

	/** @param class-string $expectedClass */
	#[Test, DataProvider('ipv4Versus6DiscriminatorCases')]
	public function fromString_shouldDistinguishBetweenIpv4AndIpv6_whenInvokedWith4Or6(string $input, string $expectedClass): void {
		$result = IpAddress::fromString($input);

		$this->assertInstanceOf($expectedClass, $result);
	}

}
