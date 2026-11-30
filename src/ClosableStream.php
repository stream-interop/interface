<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

/**
 * [_ClosableStream_][] extends [_Stream_][] to afford closing the stream.
 *
 * - Directives:
 *
 *     - Implementations MAY close the encapsulated resource internally
 *       without affording [_ClosableStream_][].
 *
 * - Notes:
 *
 *     - **Not all [_Stream_][] implementations need to be closable.** It may
 *       be important for resource closing to be handled by a separate service
 *       or authority, and not be closable by [_Stream_][] consumers.
 */
interface ClosableStream extends Stream
{
    /**
     * Closes the encapsulated resource as if by [`fclose()`][],
     * [`pclose()`][], etc.
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     *     - Implementations SHOULD NOT throw when the encapsulated resource is
     *       already closed.
     *
     * - Notes:
     *
     *     - **A repeated `close()` can still throw.** Consumers might expect
     *       closing an already-closed stream to do nothing, as the directive
     *       advises and most projects in the Stream-Interop research do.
     *       However, [`fclose()`][] on a closed resource throws a _TypeError_,
     *       so some implementations treat a repeated `close()` as a failure
     *       and throw a [_StreamThrowable_][]. A consumer that may close a
     *       stream twice can check `isClosed()` first, and so can an
     *       implementation before it calls [`fclose()`][].
     *
     * @throws StreamThrowable on failure.
     */
    public function close() : void;
}
