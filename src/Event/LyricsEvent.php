<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a lyrics meta event
 *
 * Lyrics events should be in the first track, and can
 * be spread out (using delta) to line up with the music.
 *
 * @package    Midi
 * @subpackage Event
 */
class LyricsEvent extends MetaEvent {
	public function getParamDescription(): string {
		return $this->data;
	}

	/**
	 * @uses  MetaEventType::LYRICS
	 */
	public function getSubtype(): int {
		return MetaEventType::LYRICS;
	}
}
