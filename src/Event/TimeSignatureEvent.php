<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use RangeException;

/**
 * Represents the set time signature meta event
 *
 * This event should be in the first track. There may be
 * multiple time signature events (if the time signature
 * changes in the middle of the song, for example).
 *
 * @package    Midi
 * @subpackage Event
 */
class TimeSignatureEvent extends MetaEvent {

	/**
	 * @param int $denominator Must be a power of 2
	 * @param int $metronomePulse The number of clock ticks per metronome pulse
	 */
	public function __construct(int $numerator, int $denominator, int $metronomePulse = 24, int $thirtySecondNotesPerQuarterNote = 8) {
        if (($denominator & ($denominator - 1)) !== 0 || $denominator <= 0) {
            throw new RangeException("denominator must be a power of 2, got {$denominator}");
        }

		parent::__construct(array($numerator, log($denominator, 2), $metronomePulse, $thirtySecondNotesPerQuarterNote));
	}

	/**
	 * @uses  TimeSignatureEvent::getTimeSignature()
	 */
	public function getParamDescription(): string {
		return
			self::getTimeSignature($this->data[0], $this->data[1]) .
			', metronome pulses every ' . $this->data[2] . ' clock ticks, ' .
			$this->data[3] . ' 32nd notes per quarter note';
	}

	/**
	 * Gets a user-friendly time signature
	 *
	 * @param int $logarithmicDenominator The base 2 logarithm of the actual denominator
	 *                                     (e.g. 1 instead of 2, 2 instead of 4, 4 instead of 16, etc.)
	 * @todo  Move to Util
	 */
	public static function getTimeSignature(int $numerator, int $logarithmicDenominator): string {
		return $numerator . '/' . pow(2, $logarithmicDenominator);
	}

	/**
	 * @uses  MetaEventType::TIME_SIGNATURE
	 */
	public function getSubtype(): int {
		return MetaEventType::TIME_SIGNATURE;
	}
}
