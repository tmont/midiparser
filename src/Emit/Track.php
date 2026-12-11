<?php

/**
 * Tmont\Midi\Emit\Track
 *
 * @package    Midi
 * @subpackage Emit
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Emit;

use Tmont\Midi\Delta;
use Tmont\Midi\TrackHeader;
use Tmont\Midi\Event;

/**
 * Represents a MIDI track
 *
 * @package    Midi
 * @subpackage Emit
 */
class Track {
	private array $chunks;

	public function __construct() {
		$this->chunks = array();
	}

	/**
	 * Appends an event to the track data
	 *
	 * @param ?Delta $delta The delta to wait before firing the event; if not given
	 *                      a delta of zero is assumed
	 */
	public function appendEvent(Event $event, ?Delta $delta = null): static {
		if ($delta === null) {
			$delta = new Delta(0);
		}

		array_push($this->chunks, $delta, $event);
		return $this;
	}

	/**
	 * Gets the track data as a binary string
	 *
	 * @uses  Chunk::getLength()
	 * @uses  Chunk::toBinary()
	 * @uses  Track::createTrackHeader()
	 * @uses  TrackHeader::toBinary()
	 *
	 */
	public function getData(): string {
		$data = '';
		$size = 0;
		foreach ($this->chunks as $chunk) {
			$size += $chunk->getLength();
			$data .= $chunk->toBinary();
		}

		return $this->createTrackHeader($size)->toBinary() . $data;
	}

	/**
	 * Creates a track header chunk
	 *
	 * @param int $size The length of the track in bytes
	 */
	public function createTrackHeader(int $size): TrackHeader {
		return new TrackHeader($size);
	}
}
