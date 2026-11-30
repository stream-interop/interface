<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

/**
 * [_ReadonlyStream_][] is a marker interface that extends [_Stream_][] to
 * indicate the implementation attempts to enforce readonly constraints on
 * the encapsulated resource.
 *
 * - Directives:
 *
 *     - Implementations MUST open the encapsulated resource inside the
 *       [_ReadonlyStream_][].
 *
 *     - Implementations MUST open the encapsulated resource as `php://input`
 *       or `php://memory`.
 *
 *     - Implementations MAY open the encapsulated resource in a mode that
 *       allows writing (`rb+`, `w+`, etc.) to allow initialization.
 *
 *     - Implementations MAY initialize the encapsulated resource after
 *       opening (e.g., by copying a constructor argument to the encapsulated
 *       resource).
 *
 *     - Implementations MUST NOT modify, or allow modification of, the
 *       encapsulated resource content after initialization, whether by
 *       implementing [_WritableStream_][] or by some other means.
 *
 *     - Implementations MUST NOT expose the encapsulated resource, whether
 *       by implementing [_ResourceStream_][] or by some other means.
 *
 *     - Implementations MAY allow closing of the encapsulated resource,
 *       whether by implementing [_ClosableStream_][] or by some other means.
 *
 * - Notes:
 *
 *     - **The readonly constraints are necessarily strict.** Whereas readonly
 *       on scalar and array properties can be implemented relatively easily,
 *       readonly on a resource property is more difficult. The encapsulated
 *       resource, including both its content and its pointer, must be
 *       inaccessible from outside the [_ReadonlyStream_][] (e.g., through a
 *       resource passed to its constructor) to ensure it cannot be modified
 *       from outside the [_ReadonlyStream_][]. Its own methods, such as those
 *       of [_ReadableStream_][] and [_SeekableStream_][], can still move the
 *       pointer.
 *
 *     - **[_ReadonlyStream_][] implementations may be memory-intensive.** This
 *       is because they usually have to be initialized with a copy of the
 *       original resource, typically a file resource, thereby reading all of
 *       it into a `php://memory` resource.
 *
 *     - **The implementation chooses how to make a copy.** Implementors
 *       might expect [_ReadonlyStream_][] to specify where and how to copy a
 *       caller's resource. However, the directives govern only the
 *       encapsulated resource, which is the copy, so those choices are the
 *       implementation's. A constructor or a static factory method of the
 *       class can make the copy. The copy can hold all of a seekable
 *       resource, with the caller's pointer restored afterward, or the rest
 *       of the resource from its pointer onward, with the caller's pointer
 *       left at the end.
 *
 *     - **`php://temp` can move a copy to disk.** Implementors might reach
 *       for `php://temp` to save memory. However, once its content reaches
 *       a limit (2 MB by default), `php://temp` moves the content into a
 *       file in the system temporary directory, where code outside the
 *       [_ReadonlyStream_][] could modify it. `php://memory` never moves its
 *       content to disk.
 *
 *     - **`php://input` is natively readonly.** It does not need to be copied
 *       to a `php://memory` resource, and does not need to be initialized.
 *
 *     - **A large request body may be kept on disk.** Implementors might
 *       expect `php://input` to be as far out of reach as a `php://memory`
 *       copy. However, PHP may keep a large request body in a
 *       temporary file; under the built-in web server, a 300 KB body was
 *       kept in the system temporary directory, and writing to that file
 *       changed what `php://input` returned. An implementation that needs
 *       the stronger guarantee can copy `php://input` into `php://memory`.
 *
 *     - **`php://input` can seek only within what PHP has read.** Implementors
 *       might expect to seek anywhere in the request body. However, for a
 *       `PUT`, `PATCH`, or other non-`POST` request, or a `POST` with
 *       `enable_post_data_reading` off, PHP reads the body only as the script
 *       reads `php://input`, and [`fseek()`][] reaches only the part PHP has
 *       read so far; for example, under CGI and the built-in web server,
 *       `fseek($resource, -5, SEEK_END)` failed on a freshly opened
 *       `php://input` for a `PUT` request. Once the whole body has been read,
 *       seeking reaches all of it, so an implementation can read the whole
 *       body before its first seek.
 */
interface ReadonlyStream extends Stream
{
}
