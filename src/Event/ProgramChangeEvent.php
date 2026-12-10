<?php

/**
 * \Tmont\Midi\Event\ProgramChangeEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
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
 * @since      1.0
 */
class ProgramChangeEvent extends ChannelEvent {

	/**
	 * @return string
	 * @uses  Instrument::getInstrumentName()
	 *
	 * @since 1.0
	 */
	public function getParamDescription() {
		return Instrument::getInstrumentName($this->param1);
	}

	/**
	 * @return int
	 * @uses  EventType::PROGRAM_CHANGE
	 *
	 * @since 1.0
	 */
	public function getType() {
		return EventType::PROGRAM_CHANGE;
	}

	/**
	 * @return int
	 * @since 1.0
	 *
	 */
	public function getLength() {
		return 2;
	}

}

?>
