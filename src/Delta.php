<?php

/**
 * Tmont\Midi\Delta
 *
 * @package   Midi
 * @copyright � 2009 Tommy Montgomery <http://phpmidiparser.com>
 * @since     1.0
 */

namespace Tmont\Midi;

use Tmont\Midi\Util\Util;

/**
 * Represents a variable-length delta time
 *
 * @package Midi
 * @since   1.0
 */
class Delta implements Chunk {

	/**
	 * @var int
	 */
	private $ticks;

	/**
	 * Constructor
	 *
	 * @param int $ticks The number of MIDI clock ticks in this delta event
	 * @since 1.0
	 *
	 */
	public function __construct($ticks) {
		$this->ticks = $ticks;
	}

	/**
	 * Describe this function
	 *
	 * @return array
	 * @since 1.0
	 *
	 */
	public function getData() {
		return array($this->ticks);
	}

	/**
	 * @return binary
	 * @uses  Util::getDeltaByteSequence()
	 *
	 * @since 1.0
	 */
	public function toBinary() {
		return Util::getDeltaByteSequence($this->ticks);
	}

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function __toString() {
		return 'Delta value: ' . $this->ticks;
	}

	/**
	 * @return int
	 * @uses  toBinary()
	 *
	 * @since 1.0
	 */
	public function getLength() {
		return strlen($this->toBinary());
	}

}

?>
