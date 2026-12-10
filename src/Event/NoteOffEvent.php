<?php

/**
 * \Tmont\Midi\Event\NoteOffEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Note;

/**
 * Represents a note off channel event
 *
 * This event turns a previously turned on note off. It is
 * the equivalent of a note on event with a velociy of zero.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class NoteOffEvent extends ChannelEvent {

	/**
	 * @return string
	 * @uses  Note::getNoteName()
	 *
	 * @since 1.0
	 */
	public function getParamDescription() {
		return Note::getNoteName($this->param1) . ' with velocity ' . $this->param2;
	}

	/**
	 * @return int
	 * @uses  EventType::NOTE_OFF
	 *
	 * @since 1.0
	 */
	public function getType() {
		return EventType::NOTE_OFF;
	}

}

?>
