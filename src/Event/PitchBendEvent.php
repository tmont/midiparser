<?php

/**
 * \Tmont\Midi\Event\PitchBendEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents the pitch bend channel event
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class PitchBendEvent extends ChannelEvent {

	/**
	 * @return string
	 * @uses  pitchBendToCents()
	 *
	 * @since 1.0
	 */
	public function getParamDescription() {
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
	 * @since 1.0
	 *
	 */
	public static function pitchBendToCents($param1, $param2) {
		$param1 &= 0x0FFF;
		$param2 = ($param2 & 0x0FFF) << 2;
		$total = $param2 | $param1;

		$total -= 8192;
		$cents = round($total / 81.92);
		return $cents;
	}

	/**
	 * @return int
	 * @uses  EventType::PITCH_BEND
	 *
	 * @since 1.0
	 */
	public function getType() {
		return EventType::PITCH_BEND;
	}

}

?>
