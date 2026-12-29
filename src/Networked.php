<?php

namespace Slendium\Http;

/**
 * Wrapper for values that have network information associated with them.
 *
 * @since 1.0
 * @template TPayload
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
final readonly class Networked {

	/** @since 1.0 */
	public function __construct(

		/** @since 1.0 */
		public Networked\SocketAddress $address,

		/**
		 * @since 1.0
		 * @var TPayload
		 */
		public mixed $payload,

	) { }

}
