<?php

/**
 * @package   Midi
 * @copyright © 2009 Tommy Montgomery
 */

namespace Tmont\Midi;

use Tmont\Midi\Util\Util;

/**
 * Represents a MIDI file header
 *
 * @package Midi
 */
class FileHeader implements Chunk {
	protected int $midiFormat;
	protected int $numTracks;
	protected int $timeDivision;

	/**
	 * The length of a MIDI file header
	 */
	const int LENGTH = 14;

	/**
	 * @param int $midiFormat The MIDI file format; valid values are 0, 1 or 2
	 * @param int $numTracks The number of tracks in the MIDI file
	 * @param int $timeDivision The number of clock ticks per quarter note (240 is the standard)
	 */
	public function __construct(int $midiFormat, int $numTracks, int $timeDivision) {
		$this->midiFormat = $midiFormat;
		$this->numTracks = $numTracks;
		$this->timeDivision = $timeDivision;
	}

	public function getLength(): int {
		return self::LENGTH;
	}

	/**
	 * @return array [0] => midi format, [1] => # of tracks, [2] => time division
	 */
	public function getData(): array {
		return array(
			$this->midiFormat,
			$this->numTracks,
			$this->timeDivision
		);
	}

	public function getMidiFormat(): int {
		return $this->midiFormat;
	}

	/**
	 * @uses  Util::pack()
	 */
	public function toBinary(): string {
		return
			Util::pack(0x4D, 0x54, 0x68, 0x64) .
			Util::pack(0x00, 0x00, 0x00, 0x06) .
			Util::pack(0x00, $this->midiFormat) .
			Util::pack($this->numTracks >> 8, $this->numTracks & 0xFF) .
			Util::pack($this->timeDivision >> 8, $this->timeDivision & 0xFF);
	}

	public function __toString(): string {
		return
			'MIDI file header: MIDI format ' .
			$this->midiFormat . ', ' .
			$this->numTracks . ' tracks, time division: ' .
			$this->timeDivision;
	}
}
