<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

/**
 * [_Stream_][] is a common baseline for streams.
 *
 * - Notes:
 *
 *     - **The `$metadata` property is expected to change dynamically.** That
 *       is, as the encapsulated resource gets read from and written to,
 *       the metadata for that resource is likely to change. Thus, the
 *       `$metadata` property value is expected to change along with it.
 *       In practical terms, this likely means a [`stream_get_meta_data()`][]
 *       call on each access of `$metadata`.
 *
 *     - **There are no `isReadable()`, etc. methods.** If necessary, such
 *       functionality can be determined by typehinting against the interface,
 *       or by checking `instanceof`, etc.
 *
 *     - **The encapsulated resource is not exposed publicly here.** The
 *       encapsulated resource may remain private or protected. See the
 *       [_ResourceStream_][] interface for details on making the encapsulated
 *       resource publicly accessible.
 *
 *     - **Cloning shares the encapsulated resource.** Consumers might expect
 *       a cloned stream to be independent of the original. However, PHP
 *       copies the property that holds the resource, so the original and the
 *       clone share one resource, with one pointer and one open-or-closed
 *       state; closing the clone also closes the original. An implementation
 *       that needs independent clones can copy the resource in `__clone()`.
 *
 *     - **Serializing does not preserve the resource.** Consumers might
 *       expect `unserialize(serialize($stream))` to give an equivalent
 *       stream. However, PHP serializes a resource as the integer `0`, so
 *       the unserialized stream has no resource at all. An implementation
 *       can refuse serialization by throwing from `__serialize()` and
 *       `__unserialize()`, or can serialize what it needs to reopen the
 *       resource, such as a file name.
 *
 * @phpstan-import-type metadata_array from StreamTypeAliases
 */
interface Stream
{
    /**
     * Represents the metadata for the encapsulated resource as if by
     * [`stream_get_meta_data()`][].
     *
     * - Directives:
     *
     *     - Implementations MUST provide the most-recent metadata for the
     *       encapsulated resource at the moment of property access; if the
     *       encapsulated resource is closed, implementations MUST return an
     *       empty array.
     *
     *     - Implementations MUST NOT allow `$metadata` to be publicly settable,
     *       either as a property or via property hook or method.
     *
     * - Notes:
     *
     *     - **PHP judges a `mode` by its first character and any `+`.**
     *       Implementations might treat a resource as readable when its `mode`
     *       contains an `r`, and as writable when it contains a `w`. However,
     *       `rw` opens a file read-only, and `wr` opens it write-only. So a
     *       resource is readable when its `mode` starts with `r` or contains
     *       `+`, and writable when it starts with `w`, `a`, `x`, or `c`, or
     *       contains `+`.
     *
     *     - **The closed-stream empty array is not a `metadata_array`.**
     *       Implementors might expect PHPStan to accept the `[]` that a closed
     *       stream returns. However, `metadata_array` requires most of its
     *       keys, so a hook declared `@var metadata_array` fails on
     *       `return []`. An implementation can leave the hook's type to
     *       `@inheritdoc`, so that PHPStan checks what the hook returns
     *       against a plain `array`; reads of `$metadata` keep the
     *       `metadata_array` type.
     *
     * @var metadata_array
     */
    public array $metadata { get; }

    /**
     * Returns `true` if the encapsulated resource has been closed, or `false` if not.
     */
    public function isClosed() : bool;

    /**
     * Returns `true` if the encapsulated resource is still open, or `false` if not.
     */
    public function isOpen() : bool;
}
