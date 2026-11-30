<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

use const SEEK_CUR;
use const SEEK_END;
use const SEEK_SET;

/**
 * [_SeekableStream_][] extends [_Stream_][] to afford moving the stream pointer
 * position back and forth.
 *
 * - Directives:
 *
 *     - If the encapsulated resource is not seekable at the time it becomes
 *       available to the [_SeekableStream_][], implementations MUST throw a
 *       [_StreamThrowable_][].
 */
interface SeekableStream extends Stream
{
    /**
     * Moves the stream pointer position to the beginning of the stream as if
     * by [`rewind()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * @throws StreamThrowable on failure.
     */
    public function rewind() : void;

    /**
     * Moves the stream pointer position to the `$offset` as if by [`fseek()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * - Notes:
     *
     *     - **The `SEEK_CUR|SEEK_SET|SEEK_END` type is not enforced at
     *       runtime.** Implementors might expect the type to keep other
     *       `$whence` values out. However, the native type is `int`, so a
     *       caller without static analysis can pass any integer, and
     *       [`fseek()`][] does not always reject it; for example, on macOS
     *       a plain file accepts a `$whence` of `3` or `4` and moves the
     *       pointer, while `php://memory` refuses both. An implementation can
     *       check `$whence` itself and throw a [_StreamThrowable_][];
     *       declaring `@param int $whence` on the implementing method keeps
     *       PHPStan from reporting that check as dead code.
     *
     *     - **A failed seek can move the pointer.** Consumers might expect a
     *       failed seek to leave the pointer where it was. However, on some
     *       streams a failed [`fseek()`][] leaves the pointer elsewhere; for
     *       example, after `fseek($resource, -100, SEEK_END)` fails on a
     *       5-byte `php://memory` resource, [`ftell()`][] returns `false`, and
     *       the next read starts from the beginning. An implementation can
     *       note the position and the end-of-file state before seeking, and
     *       restore them when the seek fails.
     *
     * @param SEEK_CUR|SEEK_SET|SEEK_END $whence
     * @throws StreamThrowable on failure.
     */
    public function seek(int $offset, int $whence = SEEK_SET) : void;

    /**
     * Returns the current stream pointer position as if by [`ftell()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST throw a [_StreamThrowable_][] on failure.
     *
     * @throws StreamThrowable on failure.
     */
    public function tell() : int;
}
