<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Key;

/**
 * Represents a set key signature event
 *
 * This event sets the key signature for the song. It should
 * always be in the first track. There can be multiple key
 * signature events per song.
 *
 * @package    Midi
 * @subpackage Event
 */
class KeySignatureEvent extends MetaEvent {

	/**
	 * @param int $accidentals 256 - # of flats, 0 + # of sharps
	 * @param int $mode 0 for major, 1 for minor
	 */
	public function __construct(int $accidentals, int $mode) {
		parent::__construct(array($accidentals, $mode));
	}

	/**
	 * @uses  Key::getKeySignature()
	 */
	public function getParamDescription(): string {
		return Key::getKeySignature($this->data[0], $this->data[1]);
	}

	/**
	 * @uses  MetaEventType::KEY_SIGNATURE
	 */
	public function getSubtype(): int {
		return MetaEventType::KEY_SIGNATURE;
	}
}
