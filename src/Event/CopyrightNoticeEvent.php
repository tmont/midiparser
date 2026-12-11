<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents the copyright notice meta event
 *
 * This event should always have a delta time of zero
 * and be in the first track.
 *
 * @package    Midi
 * @subpackage Event
 */
class CopyrightNoticeEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::COPYRIGHT_NOTICE
	 */
	public function getSubtype(): int {
		return MetaEventType::COPYRIGHT_NOTICE;
	}
}
