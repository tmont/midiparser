<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Note;

/**
 * Represents the note aftertouch channel event
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Describe what this event actually does
 */
class NoteAftertouchEvent extends ChannelEvent {
	/**
	 * @uses  Note::getNoteName()
	 */
	public function getParamDescription(): string {
		return Note::getNoteName($this->param1) . ' with amount ' . $this->param2;
	}

	/**
	 * @uses  EventType::NOTE_AFTERTOUCH
	 */
	public function getType(): int {
		return EventType::NOTE_AFTERTOUCH;
	}
}
