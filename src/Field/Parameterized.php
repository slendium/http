<?php

namespace Slendium\Http\Field;

use ArrayAccess;
use Countable;
use Traversable;

/**
 * Wrapper for values that can be associated with HTTP parameters: `"; param1=value; param2=value; ..."`.
 *
 * @since 1.0
 * @template TValue
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
final readonly class Parameterized {

	/**
	 * Creates a new parameterized but return-hints the interface to help static analyzers.
	 * @internal
	 * @template T
	 * @param T $data
	 * @param ArrayAccess<(non-empty-string&lowercase-string)|int<0,max>,?Item>&Countable&Traversable<non-empty-string&lowercase-string,Item> $parameters
	 * @return Parameterized<T>
	 */
	public static function newInterface(mixed $data, ArrayAccess&Countable&Traversable $parameters): Parameterized {
		return new self($data, $parameters);
	}

	/**
	 * Creates a new `Parameterized` with an empty parameter list.
	 * @internal
	 * @template T
	 * @param T $data
	 * @return Parameterized<T>
	 */
	public static function withoutParameters(mixed $data): Parameterized {
		return new self($data, new Parameters([ ]));
	}

	/** @since 1.0 */
	public function __construct(

		/**
		 * @since 1.0
		 * @var TValue
		 */
		public mixed $data,

		/**
		 * The map of parameters associated with the value (usually an item or inner list).
		 *
		 * RFC 9651: "Implementations MUST provide access to Parameters both by index and by key. Specifications
		 * MAY use either means of accessing them."
		 *
		 * @since 1.0
		 * @var ArrayAccess<(non-empty-string&lowercase-string)|int<0,max>,?Item>&Countable&Traversable<non-empty-string&lowercase-string,Item>
		 */
		public ArrayAccess&Countable&Traversable $parameters,

	) { }

}
