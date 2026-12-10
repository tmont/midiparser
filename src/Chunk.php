<?php

/**
 * Tmont\Midi\Chunk
 *
 * @package   Midi
 * @copyright � 2009 Tommy Montgomery <http://phpmidiparser.com>
 * @since     1.0
 */

namespace Tmont\Midi;

/**
 * Represents a MIDI chunk (event, delta time, file header, etc.)
 *
 * @package Midi
 * @since   1.0
 */
interface Chunk {

	/**
	 * Gets the data associated with this chunk
	 *
	 * @return array
	 * @since 1.0
	 *
	 */
	public function getData();

	/**
	 * Gets the string representation of this chunk
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function __toString();

	/**
	 * Gets the binary representation of this chunk
	 *
	 * @return binary
	 * @since 1.0
	 *
	 */
	public function toBinary();

	/**
	 * Gets the length of this chunk in bytes
	 *
	 * @return int
	 * @since 1.0
	 *
	 */
	public function getLength();

}

?>
