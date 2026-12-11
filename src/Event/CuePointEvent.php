<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a cue point meta event
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Document what this event actually does
 */
class CuePointEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::CUE_POINT
	 */
	public function getSubtype(): int {
		return MetaEventType::CUE_POINT;
	}
}
