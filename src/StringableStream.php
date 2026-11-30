<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

use Stringable;

/**
 * [_StringableStream_][] extends [_Stream_][] to afford idempotent reading from
 * the encapsulated resource.
 *
 * - Directives:
 *
 *     - If the encapsulated resource is not readable at the time it becomes
 *       available to the [_StringableStream_][], implementations MUST throw a
 *       [_StreamThrowable_][].
 *
 *     - If the encapsulated resource is not seekable at the time it becomes
 *       available to the [_StringableStream_][], implementations MUST throw a
 *       [_StreamThrowable_][].
 *
 *     - Implementations MAY convert all or part of the encapsulated resource
 *       to a string internally without affording [_StringableStream_][].
 *
 * - Notes:
 *
 *     - **These methods are idempotent.** Repeated sequential calls to an
 *       unchanged resource will return the exact same result, without exposing
 *       side effects (such as the pointer position being changed).
 *
 *     - **A stateful read filter changes the resource on each read.**
 *       Consumers might expect repeated idempotent reads to return the same
 *       result whatever filters the resource carries. However, a filter
 *       appended for reading stays attached and keeps its state when the
 *       pointer moves, so a stateful filter leaves the resource changed after
 *       each read. For example, with `zlib.deflate` appended as a read
 *       filter, a first `__toString()` returns the compressed contents, and a
 *       second returns an empty string.
 *
 *     - **Repositioning the pointer clears the end-of-file state.**
 *       Implementors might expect that seeking back to the initial location
 *       undoes an idempotent read. However, [`fseek()`][] clears the
 *       end-of-file indicator even when seeking to the current position, so
 *       a stream that was at end-of-file would no longer report it. An
 *       implementation can restore the state by reading one byte after the
 *       final seek when the stream was at end-of-file beforehand, and seeking
 *       back again if that read returns a byte.
 */
interface StringableStream extends Stream, Stringable
{
    /**
     * Returns the entire contents of the encapsulated resource as if by
     * [`rewind()`][]ing before returning [`stream_get_contents()`][].
     *
     * - Directives:
     *
     *     - After reading, implementations MUST reposition the encapsulated
     *       resource pointer to its initial location.
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * @throws StreamThrowable on failure.
     */
    public function __toString() : string;

    /**
     * Returns a string from the encapsulated resource as if by [`fseek()`][]ing
     * before reading.
     *
     * - Directives:
     *
     *     - If the `$offset` is negative, implementations MUST begin reading at
     *       that many bytes from the end of the stream; otherwise,
     *       implementations MUST begin reading at that many bytes from the
     *       start of the stream.
     *
     *     - If the `$length` is null, implementations MUST return all remaining
     *       bytes from the stream; otherwise, implementations MUST return up to
     *       that many bytes from the stream.
     *
     *     - After reading, implementations MUST reposition the encapsulated
     *       resource pointer to its initial location.
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * - Notes:
     *
     *     - **The `?int<0,max>` type is not enforced at runtime.**
     *       Implementors might expect the type to keep negative lengths out.
     *       However, the native type is `?int`, so a caller without static
     *       analysis can pass a negative length; [`stream_get_contents()`][]
     *       reads `-1` as all remaining bytes, and rejects a lower length with
     *       a _ValueError_, which is not a [_StreamThrowable_][]. An
     *       implementation can check the length itself and throw a
     *       [_StreamThrowable_][]; declaring `@param ?int $length` on the
     *       implementing method keeps PHPStan from reporting that check as
     *       dead code.
     *
     * @param ?int<0,max> $length
     * @throws StreamThrowable on failure.
     */
    public function subString(int $offset, ?int $length = null) : string;
}
