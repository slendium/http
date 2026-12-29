<?php

namespace Slendium\HttpTests\Unit\Networked;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Http\Networked\IpAddress;
use Slendium\Http\Networked\SocketAddress;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(SocketAddress::class)]
final class SocketAddressTest extends TestCase {

	#[Test]
	public function __toString_shouldAddSquareBrackets_whenIpv6(): void {
		$sut = new SocketAddress(IpAddress::V6([ 0xff40, 0, 0, 0, 0, 0, 0, 0x4a0 ]), 8080);

		$result = $sut->__toString();

		$this->assertSame('[ff40::4a0]:8080', $result);
	}

	#[Test]
	public function __toString_shouldNotBracketize_whenIpv4(): void {
		$sut = new SocketAddress(IpAddress::V4([ 127, 0, 0, 1 ]), 8080);

		$result = $sut->__toString();

		$this->assertSame('127.0.0.1:8080', $result);
	}

}
