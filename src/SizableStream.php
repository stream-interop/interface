<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

/**
 * [_SizableStream_][] extends [_Stream_][] to afford getting the full length of
 * the stream in bytes.
 *
 * - Directives:
 *
 *     - Implementations MAY get the size of the encapsulated resource
 *       internally without affording [_SizableStream_][].
 *
 * - Notes:
 *
 *     - **Not all [_Stream_][] implementations need to be sizable.** Some
 *       encapsulated resources may be unable to report a size; for example,
 *       remote or write-only resources.
 */
interface SizableStream extends Stream
{
    /**
     * Returns the length of the encapsulated resource in bytes as if by the
     * [`fstat()`][] value for `size`, or `null` if indeterminate or on error.
     *
     * - Notes:
     *
     *     - **A pipe or socket has no length.** Consumers might expect
     *       `getSize()` to report how many bytes a stream holds. However,
     *       [`fstat()`][] reports a pipe or socket as something other than a
     *       regular file, and its `size` there is `0`, or on some platforms
     *       the number of bytes buffered so far (e.g., `5` for a [`popen()`][]
     *       pipe that has received `hello`, then `0` once that has been read).
     *       An implementation can return `null` for such a resource, since
     *       its size is indeterminate.
     *
     * @return ?int<0,max>
     */
    public function getSize() : ?int;
}
