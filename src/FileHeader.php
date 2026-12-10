<?php

/**
 * \Tmont\Midi\FileHeader
 *
 * @package   Midi
 * @copyright � 2009 Tommy Montgomery <http://phpmidiparser.com>
 * @since     1.0
 */

namespace Tmont\Midi;

use Tmont\Midi\Util\Util;
use Tmont\Midi\Chunk;

/**
 * Represents a MIDI file header
 *
 * @package Midi
 * @since   1.0
 */
class FileHeader implements Chunk {

	/**
	 * @var int
	 */
	protected $midiFormat;

	/**
	 * @var int
	 */
	protected $numTracks;

	/**
	 * @var int
	 */
	protected $timeDivision;

	/**
	 * The length of a MIDI file header
	 *
	 * @var int
	 */
	const LENGTH = 14;

	/**
	 * Constructor
	 *
	 * @param int $midiFormat The MIDI file format; valid values are 0, 1 or 2
	 * @param int $numTracks The number of tracks in the MIDI file
	 * @param int $timeDivision The number of clock ticks per quarter note (240 is the standard)
	 * @since 1.0
	 *
	 */
	public function __construct($midiFormat, $numTracks, $timeDivision) {
		$this->midiFormat = $midiFormat;
		$this->numTracks = $numTracks;
		$this->timeDivision = $timeDivision;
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
	 * @return array [0] => midi format, [1] => # of tracks, [2] => time division
	 * @since 1.0
	 *
	 */
	public function getData() {
		return array(
			$this->midiFormat,
			$this->numTracks,
			$this->timeDivision
		);
	}

	/**
	 * @return binary
	 * @uses  Util::pack()
	 *
	 * @since 1.0
	 */
	public function toBinary() {
		return
			Util::pack(0x4D, 0x54, 0x68, 0x64) .
			Util::pack(0x00, 0x00, 0x00, 0x06) .
			Util::pack(0x00, $this->midiFormat) .
			Util::pack($this->numTracks >> 8, $this->numTracks & 0xFF) .
			Util::pack($this->timeDivision >> 8, $this->timeDivision & 0xFF);
	}

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function __toString() {
		return
			'MIDI file header: MIDI format ' .
			$this->midiFormat . ', ' .
			$this->numTracks . ' tracks, time division: ' .
			$this->timeDivision;
	}

}

?>
