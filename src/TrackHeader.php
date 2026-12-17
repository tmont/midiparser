<?php

/**
 * @package   Midi
 * @copyright © 2009 Tommy Montgomery
 */

namespace Tmont\Midi;

use Tmont\Midi\Util\Util;

/**
 * Represents a MIDI track header
 *
 * @package Midi
 */
class TrackHeader implements Chunk {
	protected int $size;

	/**
	 * The length of a MIDI track header in bytes
	 */
	const int LENGTH = 8;

	/**
	 * @param int $size The size of the track in bytes
	 */
	public function __construct(int $size) {
		$this->size = $size;
	}

	/**
	 * Gets the size of the track in bytes
	 */
	public function getSize(): int {
		return $this->size;
	}

	public function getLength(): int {
		return self::LENGTH;
	}

	public function getData(): array {
		return array($this->size);
	}

	/**
	 * @uses  Util::pack()
	 */
	public function toBinary(): string {
		return
			Util::pack(0x4D, 0x54, 0x72, 0x6B) .
			Util::pack($this->size >> 24) .
			Util::pack(($this->size >> 16) & 0xFF) .
			Util::pack(($this->size >> 8) & 0xFF) .
			Util::pack($this->size & 0xFF);
	}

	/**
	 * @internal
	 */
	public function __toString(): string {
		return 'Track (' . $this->size . ' bytes)';
	}
}
