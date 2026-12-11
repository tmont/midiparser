<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents the set tempo meta event
 *
 * @package    Midi
 * @subpackage Event
 */
class SetTempoEvent extends MetaEvent {
	/**
	 * @param int $mpqn Microseconds per quarter note
	 */
	public function __construct(int $mpqn) {
		parent::__construct(array(($mpqn >> 16) & 0xFF, ($mpqn >> 8) & 0xFF, $mpqn & 0xFF));
	}

	/**
	 * @uses  SetTempoEvent::getBpmFromMpqn()
	 */
	public function getParamDescription(): string {
		$mpqn = ($this->data[0] << 16) | ($this->data[1] << 8) | $this->data[2];
		return self::getBpmFromMpqn($mpqn) . ' BPM';
	}

	/**
	 * Calculates the beats per minute give the number
	 * of microseconds per quarter note
	 *
	 * @param int $mpqn The number of microseconds per quarter note
	 */
	public static function getBpmFromMpqn(int $mpqn): int {
		return (int)floor(60000000 / $mpqn);
	}

	/**
	 * @uses  MetaEventType::SET_TEMPO
	 */
	public function getSubtype(): int {
		return MetaEventType::SET_TEMPO;
	}
}
