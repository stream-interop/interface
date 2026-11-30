<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

/**
 * [_ReadableStream_][] extends [_Stream_][] to afford non-idempotent reading
 * from the stream.
 *
 * - Directives:
 *
 *     - If the encapsulated resource is not readable at the time it becomes
 *       available to the [_ReadableStream_][], implementations MUST throw a
 *       [_StreamThrowable_][].
 *
 *     - Implementations MAY read from the encapsulated resource internally
 *       without affording [_ReadableStream_][].
 *
 * - Notes:
 *
 *     - **The `eof()` method is on [_ReadableStream_][], not [_Stream_][] or
 *       [_SeekableStream_][].** End-of-file is determined as a function of
 *       reading past the end of the file, not as of seeking to the end of
 *       the file. Cf. <https://www.php.net/manual/en/function.feof.php#122925>.
 *
 *     - **These methods are non-idempotent.** They may return different
 *       results on repeated sequential calls, and may have side effects (e.g.,
 *       changing the position of the pointer.)
 */
interface ReadableStream extends Stream
{
    /**
     * Tests for end-of-file on the encapsulated resource as if by [`feof()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * @throws StreamThrowable on failure.
     */
    public function eof() : bool;

    /**
     * Returns up to `$length` bytes from the encapsulated resource as if by
     * [`fread()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * - Notes:
     *
     *     - **The `int<1,max>` type is not enforced at runtime.** Implementors
     *       might expect the type to keep zero and negative lengths out.
     *       However, the native type is `int`, so a caller without static
     *       analysis can pass any integer, and [`fread()`][] rejects a length
     *       below `1` with a _ValueError_, which is not a
     *       [_StreamThrowable_][]. An implementation can check the length
     *       itself and throw a [_StreamThrowable_][]; declaring
     *       `@param int $length` on the implementing method keeps PHPStan
     *       from reporting that check as dead code.
     *
     *     - **A huge `$length` can exhaust memory.** Consumers might expect
     *       `read(PHP_INT_MAX)` to return whatever remains. However,
     *       [`fread()`][] allocates `$length` bytes before reading, so a huge
     *       length is a fatal error, which `catch` cannot intercept. On a
     *       seekable resource, [`stream_get_contents()`][] with a length of
     *       32 KB or more returns up to that many bytes without that
     *       allocation; on a blocking pipe or socket it waits until that many
     *       bytes arrive, the resource reaches end-of-file, or a read times
     *       out. There, an implementation can make a single [`fread()`][] of a
     *       bounded length, which on a socket, or on a pipe from `popen()` or
     *       `proc_open()`, returns as soon as some bytes are available.
     *
     * @param int<1,max> $length
     * @throws StreamThrowable on failure.
     */
    public function read(int $length) : string;

    /**
     * Returns the remaining contents of the resource from the current pointer
     * position as if by [`stream_get_contents()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * @throws StreamThrowable on failure.
     */
    public function getContents() : string;
}
