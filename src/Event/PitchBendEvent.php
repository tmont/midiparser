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
	 * @param int $param1 8-bit integer
	 * @param int $param2 8-bit integer
	 * @return int Return value is between -100 (one whole tone down) and 100 (one whole tone up)
	 */
	public static function pitchBendToCents(int $param1, int $param2): int {
		// transform to 14-bit value, taking 7 LSB of both params
		$total = (($param2 & 0x7f) << 7) | ($param1 & 0x7f);

		// values below 8192 bend down, values above bend up, normalize to [-100, 100]
		return round(($total - 8192) / 81.92);
	}

	/**
	 * @uses  EventType::PITCH_BEND
	 */
	public function getType(): int {
		return EventType::PITCH_BEND;
	}

	public static function fromCents(int $channel, int $cents): self {
		$value = floor($cents * 81.92) + 8192;
		$param1 = $value & 0x7f;
		$param2 = ($value >> 7) & 0x7f;

		return new self($channel, $param1, $param2);
	}
}
