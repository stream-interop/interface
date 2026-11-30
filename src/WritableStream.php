<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

use Stringable;

/**
 * [_WritableStream_][] extends [_Stream_][] to afford writing to the stream at
 * the current pointer position.
 *
 * - Directives:
 *
 *     - If the encapsulated resource is not writable at the time it becomes
 *       available to the [_WritableStream_][], implementations MUST throw a
 *       [_StreamThrowable_][].
 *
 *     - Implementations MAY write to the encapsulated resource internally
 *       without affording [_WritableStream_][].
 *
 * - Notes:
 *
 *     - **Append mode ignores the pointer.** Consumers might expect
 *       `write()` to write at the current pointer position. However, PHP
 *       writes to a resource opened in `a` or `a+` mode at the end, wherever
 *       the pointer is, and [`ftell()`][] can then report a position other
 *       than where the write happened; for example, after `fseek(0)` and
 *       `fwrite('X')` on a 5-byte `a+` file, the file ends in `X`, yet
 *       `ftell()` reports `1`.
 */
interface WritableStream extends Stream
{
    /**
     * Writes `$data` starting at the current stream pointer position, returning
     * the number of bytes written, as if by [`fwrite()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * @throws StreamThrowable on failure.
     */
    public function write(string|Stringable $data) : int;
}
