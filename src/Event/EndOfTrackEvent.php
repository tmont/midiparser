<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents an end of track meta event
 *
 * This event should only ever appear as the last event of
 * a track. Every track should end with one of these events.
 *
 * @package    Midi
 * @subpackage Event
 */
class EndOfTrackEvent extends MetaEvent {
	public function getParamDescription(): string {
		return '';
	}

	/**
	 * @uses  MetaEventType::END_OF_TRACK
	 */
	public function getSubtype(): int {
		return MetaEventType::END_OF_TRACK;
	}
}
