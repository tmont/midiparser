<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Note;

/**
 * Represents a note off channel event
 *
 * This event turns a previously turned on note off. It is
 * the equivalent of a <code>EventType::NOTE_ON</code> event with a velocity of zero.
 *
 * @package    Midi
 * @subpackage Event
 */
class NoteOffEvent extends ChannelEvent {
	/**
	 * @uses  Note::getNoteName()
	 */
	public function getParamDescription(): string {
		return Note::getNoteName($this->param1) . ' with velocity ' . $this->param2;
	}

	/**
	 * @uses  EventType::NOTE_OFF
	 */
	public function getType(): int {
		return EventType::NOTE_OFF;
	}
}
