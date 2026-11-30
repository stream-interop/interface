# Change Log

## 1.1.0

Notes from review and from blind implementations, one narrowly scoped SHOULD
NOT, and an optional `crypto` key in `metadata_array`. No other directive or
type, and no class member, changed.

- Added to _ClosableStream_ `close()`: "Implementations SHOULD NOT throw when
  the encapsulated resource is already closed." An implementation that
  throws on a repeated `close()` still conforms.

- Added the optional `crypto` key to `metadata_array`, which
  `stream_get_meta_data()` reports for TLS streams.

- _ImmutableStream_ is described as extending _ReadonlyStream_ and
  _StringableStream_, instead of as a marker interface.

- Added notes on:

    - `mode` and readability
    - `metadata_array` keys that PHP omits for some streams
    - the closed-stream `$metadata` and PHPStan
    - cloning and serialization
    - closed _ResourceStream_ resources
    - a repeated `close()`
    - pipe and socket sizes
    - runtime checks of the `read()` length, the `seek()` whence, and the
      `subString()` length
    - huge `read()` lengths
    - failed seeks
    - end-of-file after an idempotent read
    - append mode
    - how a _ReadonlyStream_ copy is made
    - `php://temp`, `php://input`, and seeking a request body PHP reads on
      demand, for _ReadonlyStream_
    - captured and destruct-closed _ImmutableStream_ resources
    - `eof` and `unread_bytes` in _ImmutableStream_ metadata
    - what "advertised as readonly or immutable" means
    - `(array)` casts
    - stateful read filters with idempotent reads
    - what the _ReadonlyStream_ strictness Note means by "inaccessible from
      outside"

- Corrected the research claim about filters: hoa/stream offers stream
  filters, as a wrapper around PHP's own.

## 1.0.1

- Convert to Stardoc for README generation by moving source text for docs into
  the interface docblocks. This reorganizes the README but leaves normative
  intent and meaning unchanged.

- Typo fixes and code hygiene updates.

## 1.0.0

Stable release.

## 1.0.0-beta2

- Introduce StreamThrowable interface for stream-related exceptions.

- Typographical cleanup.

## 1.0.0-beta1

- Remove AppendableStream; further review indicated it is unnecessary.

- Interface is stabilizing and ready for wide adoption.

## 1.0.0-alpha2

Modifications from public and private review; extending public review period.

- Extract PHPStan aliases to StreamTypeAliases interface.

- Change type aliases from StudlyCaps to snake_case to visually differentiate between classes and non-class type aliases.

- Add marker interfaces for readonly and immutable streams

- Add AppendableStream

## 1.0.0-alpha1

Ready for public review.

