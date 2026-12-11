<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents the pitch bend channel event
 *
 * @package    Midi
 * @subpackage Event
 */
class PitchBendEvent extends ChannelEvent {
	/**
	 * @uses  PitchBendEvent::pitchBendToCents()
	 */
	public function getParamDescription(): string {
		$cents = self::pitchBendToCents($this->param1, $this->param2);
		if ($cents > 0) {
			$cents = '+' . $cents;
		}

		return $cents . ' cents';
	}

	/**
	 * Converts the internal MIDI pitch bend value to
	 * cents (100ths of a whole tone)
	 *
	 * @param int $param1 16-bit integer
	 * @param int $param2 16-bit integer
	 * @return int Return value is between -100 (one whole tone down) and 100 (one whole tone up)
	 *
	 */
	public static function pitchBendToCents(int $param1, int $param2): int {
		$param1 &= 0x0FFF;
		$param2 = ($param2 & 0x0FFF) << 2;
		$total = $param2 | $param1;

		$total -= 8192;
		$cents = round($total / 81.92);
		return $cents;
	}

	/**
	 * @uses  EventType::PITCH_BEND
	 */
	public function getType(): int {
		return EventType::PITCH_BEND;
	}
}
