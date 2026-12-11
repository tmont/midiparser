<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Instrument;

/**
 * Represents a program change event
 *
 * A program change is essentially an instrument change.
 * These events change the instrument of a channel.
 *
 * @package    Midi
 * @subpackage Event
 */
class ProgramChangeEvent extends ChannelEvent {
	/**
	 * @uses  Instrument::getInstrumentName()
	 */
	public function getParamDescription(): string {
		return Instrument::getInstrumentName($this->param1);
	}

	/**
	 * @uses  EventType::PROGRAM_CHANGE
	 */
	public function getType(): int {
		return EventType::PROGRAM_CHANGE;
	}

	public function getLength(): int {
		return 2;
	}
}
