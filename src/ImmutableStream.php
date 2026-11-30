<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

/**
 * [_ImmutableStream_][] extends [_ReadonlyStream_][] and [_StringableStream_][]
 * to indicate the implementation attempts to enforce immutability constraints
 * on the encapsulated resource.
 *
 * - Directives:
 *
 *     - Implementations MUST adhere to all [_ReadonlyStream_][] constraints.
 *
 *     - Implementations MUST NOT allow non-idempotent reading of the
 *       encapsulated resource, whether by implementing [_ReadableStream_][] or
 *       by some other means.
 *
 *     - Implementations MUST NOT expose the state of the encapsulated
 *       resource pointer, whether by implementing [_SeekableStream_][] or by
 *       some other means.
 *
 *     - Implementations MUST NOT allow closing of the encapsulated resource
 *       before the [_ImmutableStream_][] is destructed, whether by
 *       implementing [_ClosableStream_][] or by some other means.
 *
 *     - Implementations MUST NOT allow mutation of the `$metadata` property.
 *
 * - Notes:
 *
 *     - **The immutability constraints are necessarily strict.** Immutability
 *       of a resource is incompatible with non-idempotent reading; doing so
 *       modifies its pointer position, thereby changing its state. Likewise,
 *       closing the resource changes its state. These constraints leave only
 *       [_StringableStream_][] and [_SizableStream_][] as compatible
 *       interfaces.
 *
 *     - **The `$metadata` can be captured once.** Implementors might expect
 *       to fetch `$metadata` anew on each access, as the [_Stream_][]
 *       directive describes. However, nothing about an immutable resource
 *       changes, as long as its idempotent reads also restore the
 *       end-of-file state (see [_StringableStream_][]), so metadata captured
 *       at construction remains the most-recent metadata. This matters for a
 *       `readonly` class, since PHP does not allow hooks on readonly
 *       properties; such an implementation can capture `$metadata` into a
 *       readonly property instead.
 *
 *     - **Reporting `eof` and `unread_bytes` does not expose the pointer.**
 *       Implementors might expect those keys of `$metadata` to expose the
 *       state of the pointer, since both reflect it. However, like the rest
 *       of the metadata, they keep the values they had at construction
 *       (`false` and `0` for a `php://memory` copy or for `php://input`), so
 *       a consumer sees no movement of the pointer.
 *
 *     - **Closing on destruct breaks clones.** Implementors might close the
 *       encapsulated resource in `__destruct()`, since closing before then is
 *       not allowed. However, a clone shares the resource, so destroying one
 *       clone would close the resource of every other. PHP frees the
 *       resource once the last stream holding it is gone, so an
 *       [_ImmutableStream_][] need not close it at all.
 */
interface ImmutableStream extends ReadonlyStream, StringableStream
{
}
