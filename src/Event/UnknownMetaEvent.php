<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a meta event that is unsupported by the MIDI
 * specification
 *
 * @package    Midi
 * @subpackage Event
 */
class UnknownMetaEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::UNKNOWN
	 */
	public function getSubtype(): int {
		return MetaEventType::UNKNOWN;
	}
}
