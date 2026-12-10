<?php

/**
 * \Tmont\Midi\TrackHeader
 *
 * @package   Midi
 * @copyright � 2009 Tommy Montgomery <http://phpmidiparser.com>
 * @since     1.0
 */

namespace Tmont\Midi;

use Tmont\Midi\Util\Util;

/**
 * Represents a MIDI track header
 *
 * @package Midi
 * @since   1.0
 */
class TrackHeader implements Chunk {

	/**
	 * @var int
	 */
	protected $size;

	/**
	 * The length of a MIDI track header in bytes
	 *
	 * @var int
	 */
	const LENGTH = 8;

	/**
	 * Constructor
	 *
	 * @param int $size The size of the track in bytes
	 * @since 1.0
	 *
	 */
	public function __construct($size) {
		$this->size = $size;
	}

	/**
	 * Gets the size of the track in bytes
	 *
	 * @return int
	 * @todo  Get rid of this and use getData() instead
	 *
	 * @since 1.0
	 */
	public function getSize() {
		return $this->size;
	}

	/**
	 * @return int
	 * @since 1.0
	 *
	 */
	public function getLength() {
		return self::LENGTH;
	}

	/**
	 * @return array
	 * @since 1.0
	 *
	 */
	public function getData() {
		return array($this->size);
	}

	/**
	 * @return binary
	 * @uses  Util::pack()
	 *
	 * @since 1.0
	 */
	public function toBinary() {
		return
			Util::pack(0x4D, 0x54, 0x72, 0x6B) .
			Util::pack($this->size >> 24) .
			Util::pack(($this->size >> 16) & 0xFF) .
			Util::pack(($this->size >> 8) & 0xFF) .
			Util::pack($this->size & 0xFF);
	}

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function __toString() {
		return 'Track (' . $this->size . ' bytes)';
	}

}

?>
