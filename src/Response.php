<?php

namespace Slendium\Http;

/**
 * Indicates an HTTP message that is a response to a previous request.
 *
 * Note that this library assumes an HTTP/2+ model, where a `:status` pseudo-header is required, instead
 * of the traditional "HTTP status line," to communicate the status code of the response.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
interface Response extends Message { }
