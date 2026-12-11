<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a track name meta event
 *
 * This event just names the track. There should only be
 * one per track.
 *
 * @package    Midi
 * @subpackage Event
 */
class TrackNameEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::TRACK_NAME
	 */
	public function getSubtype(): int {
		return MetaEventType::TRACK_NAME;
	}
}
