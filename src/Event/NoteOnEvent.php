<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Note;

/**
 * Represents a note on channel event
 *
 * Turns a note for a channel on. To achieve polyphony, use
 * a delta time of zero with consecutive note on events.
 *
 * This event can be used in lieu of a <code>EventType::NOTE_OFF</code> event by repeating
 * the same note on the same channel with a velocity of zero.
 *
 * @package    Midi
 * @subpackage Event
 */
class NoteOnEvent extends ChannelEvent {
	/**
	 * @uses  Note::getNoteName()
	 */
	public function getParamDescription(): string {
		return Note::getNoteName($this->param1) . ' with velocity ' . $this->param2;
	}

	/**
	 * @uses  EventType::NOTE_ON
	 */
	public function getType(): int {
		return EventType::NOTE_ON;
	}
}
