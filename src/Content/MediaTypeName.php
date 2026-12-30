<?php

namespace Slendium\Http\Content;

/**
 * The structure of a media type name.
 *
 * @see https://www.rfc-editor.org/rfc/rfc6838#section-4.2
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
final readonly class MediaTypeName {

	/** @since 1.0 */
	public function __construct(

		/**
		 * The plain name, without facet or syntax suffix.
		 * @since 1.0
		 * @var non-empty-string
		 */
		public string $name,

		/**
		 * The registration facet, if specified.
		 *
		 * The facet consists of all characters before the first ".".
		 *
		 * @since 1.0
		 * @var (lowercase-string&non-empty-string)|null
		 */
		public ?string $facet = null,

		/**
		 * The structured syntax suffix, if specified.
		 *
		 * The structured syntax suffix consists of all characters after the last "+".
		 *
		 * @since 1.0
		 * @var (lowercase-string&non-empty-string)|null
		 */
		public ?string $syntax = null,

	) { }

	/** @return non-empty-string */
	public function __toString(): string {
		$result = '';
		if ($this->facet !== null) {
			$result .= "{$this->facet}.";
		}

		$result .= $this->name;
		if ($this->syntax !== null) {
			$result .= "+{$this->syntax}";
		}

		return $result;
	}

}
