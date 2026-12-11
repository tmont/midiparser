<?php

/**
 * @package   Midi
 * @copyright © 2009 Tommy Montgomery
 */

namespace Tmont\Midi;

/**
 * Represents a MIDI chunk (event, delta time, file header, etc.)
 *
 * @package Midi
 */
interface Chunk {

	/**
	 * Gets the data associated with this chunk
	 */
	public function getData(): array;

	/**
	 * Gets human-readable string representation of this chunk
	 */
	public function __toString(): string;

	/**
	 * Gets the binary representation of this chunk
	 *
	 * @return string A binary string
	 */
	public function toBinary(): string;

	/**
	 * Gets the length of this chunk in bytes
	 */
	public function getLength(): int;
}
