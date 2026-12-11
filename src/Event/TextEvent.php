<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a text meta event
 *
 * This event just provides a means of inserting whatever text
 * one wants into a track.
 *
 * @package    Midi
 * @subpackage Event
 */
class TextEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::TEXT_EVENT
	 */
	public function getSubtype(): int {
		return MetaEventType::TEXT_EVENT;
	}
}
