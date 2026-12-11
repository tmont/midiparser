<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents an instrument name meta event
 *
 * Allows you to name an instrument beyond its default MIDI name.
 *
 * @package    Midi
 * @subpackage Event
 */
class InstrumentNameEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::INSTRUMENT_NAME
	 */
	public function getSubtype(): int {
		return MetaEventType::INSTRUMENT_NAME;
	}
}
