<?php

namespace Slendium\HttpTests\Unit;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Http\Networked;
use Slendium\Http\Networked\IpAddress;
use Slendium\Http\Networked\SocketAddress;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(Networked::class)]
final class NetworkedTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$address = new SocketAddress(IpAddress::V4([ 127, 0, 0, 1 ]), 80);
		$payload = 'test';

		$result = new Networked(address: $address, payload: $payload);

		$this->assertSame($address, $result->address);
		$this->assertSame($payload, $result->payload);
	}

}
