<?php
declare(strict_types=1);

namespace StreamInterop\Interface;

/**
 * [_StreamTypeAliases_][] defines custom PHPStan types to aid static analysis.
 *
 * - ```
 *   metadata_array: array{
 *       timed_out: bool,
 *       blocked: bool,
 *       eof: bool,
 *       unread_bytes: int,
 *       stream_type: string,
 *       wrapper_type: string,
 *       wrapper_data: mixed,
 *       mode: string,
 *       seekable: bool,
 *       uri?: string,
 *       mediatype?: string,
 *       base64?: bool,
 *       crypto?: array{
 *           protocol: string,
 *           cipher_name: string,
 *           cipher_bits: int,
 *           cipher_version: string,
 *           alpn_protocol?: string
 *       }
 *   }
 *   ```
 *     - An `array` of stream metadata, as if by [`stream_get_meta_data()`][].
 *
 *     - **Some required keys can be missing.** Consumers might expect every
 *       key the type requires to be present. However, PHP omits `timed_out`,
 *       `blocked`, and `eof` for `php://temp` and `data:` resources,
 *       `wrapper_type` for pipes and sockets, and `wrapper_data` for most
 *       streams, so reading one of them can warn "Undefined array key". A
 *       consumer can read those keys with `??` and a default; PHPStan then
 *       reports the guard as unneeded, since the type marks the keys as
 *       required.
 *
 * - ```
 *   stat_array: array{
 *       dev: int<0,max>,
 *       ino: int<0,max>,
 *       mode: int<0,max>,
 *       nlink: int<0,max>,
 *       uid: int<0,max>,
 *       gid: int<0,max>,
 *       rdev: int<0,max>,
 *       size: int<0,max>,
 *       atime: int<0,max>,
 *       mtime: int<0,max>,
 *       ctime: int<0,max>,
 *       blksize: int<0,max>,
 *       blocks: int<0,max>
 *   }
 *   ```
 *     - An `array` of resource stats, as if by [`fstat()`][] or [`stat()`][].
 *
 * @see https://github.com/phpstan/phpstan-src/blob/2.1.x/resources/functionMap.php
 *
 * @phpstan-type metadata_array array{
 *     timed_out: bool,
 *     blocked: bool,
 *     eof: bool,
 *     unread_bytes: int,
 *     stream_type: string,
 *     wrapper_type: string,
 *     wrapper_data: mixed,
 *     mode: string,
 *     seekable: bool,
 *     uri?: string,
 *     mediatype?: string,
 *     base64?: bool,
 *     crypto?: array{
 *         protocol: string,
 *         cipher_name: string,
 *         cipher_bits: int,
 *         cipher_version: string,
 *         alpn_protocol?: string
 *     }
 * }
 *
 * @see https://www.php.net/manual/en/function.stat.php
 *
 * @phpstan-type stat_array array{
 *     dev: int<0,max>,
 *     ino: int<0,max>,
 *     mode: int<0,max>,
 *     nlink: int<0,max>,
 *     uid: int<0,max>,
 *     gid: int<0,max>,
 *     rdev: int<0,max>,
 *     size: int<0,max>,
 *     atime: int<0,max>,
 *     mtime: int<0,max>,
 *     ctime: int<0,max>,
 *     blksize: int<0,max>,
 *     blocks: int<0,max>
 * }
 */
interface StreamTypeAliases
{
}
