<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a marker meta event
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Document what this event actually does
 */
class MarkerEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::MARKER
	 */
	public function getSubtype(): int {
		return MetaEventType::MARKER;
	}
}
