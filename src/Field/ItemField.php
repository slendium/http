<?php

namespace Slendium\Http\Field;

use Slendium\Http\Field;

/**
 * Indicates that a field's value can be converted to a structured value.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
interface ItemField extends Field {

	/**
	 * Parses the field value into an item.
	 * @since 1.0
	 * @return Parameterized<Item>
	 */
	public function toItem(): Parameterized;

}
