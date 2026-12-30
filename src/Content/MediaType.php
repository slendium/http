<?php

namespace Slendium\Http\Content;

use Exception;

/**
 * A media type, a.k.a. MIME-type or content type.
 *
 * The RFC specifies both the main type and the subtype as a `restricted-name`. Therefor, this interface
 * also defines the main type ("major") and subtype ("minor") as the same PHP type, despite the main
 * type in practice never having a facet or syntax suffix.
 *
 * The property names "major" (main type) and "minor" (subtype) were chosen to avoid awkward referenced
 * names. Consider the property `public MediaType $type`. Accessing the main or subtype through the
 * `$type` property would then look something like `$obj->type->main` and `$obj->type->subtype`.
 *
 * @see https://www.rfc-editor.org/rfc/rfc6838
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
final readonly class MediaType {

	/**
	 * Converts a string into a media type.
	 *
	 * RFC 6838 does not specify what to do if the facet and the structured syntax suffix parts of a name
	 * overlap like so: `image/a+b.c`.
	 * Technically the facet consists of all characters before the first "." and the syntax suffix is
	 * all characters after the last "+", meaning that in the example the facet would be "a+b" and the
	 * syntax suffix would be "b.c".
	 * An exception is thrown in this case.
	 *
	 * @since 1.0
	 */
	public static function fromString(string $input): Exception|MediaType {
		return MediaTypeParser::parseString($input);
	}

	/**
	 * @since 1.0
	 * @param lowercase-string&non-empty-string $main
	 * @param lowercase-string&non-empty-string $subtype
	 */
	public static function fromNames(string $main, string $subtype): self {
		return new self(new MediaTypeName($main), new MediaTypeName($subtype));
	}

	/** @since 1.0 */
	public function __construct(

		/**
		 * The main type, such as `"image"` or `"text"`.
		 * @since 1.0
		 */
		public MediaTypeName $major,

		/**
		 * The subtype, such as `"png"`, `"plain"` or `"x.example+xml"`.
		 * @since 1.0
		 */
		public MediaTypeName $minor,

	) { }

	/** @return non-empty-string */
	public function __toString(): string {
		return "{$this->major}/{$this->minor}";
	}

}
