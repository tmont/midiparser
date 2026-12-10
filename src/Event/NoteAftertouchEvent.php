<?php

/**
 * \Tmont\Midi\Event\NoteAfterTouchEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Note;

/**
 * Represents the note aftertouch channel event
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 * @todo       Describe what this event actually does
 */
class NoteAftertouchEvent extends ChannelEvent {

	/**
	 * @return string
	 * @uses  Note::getNoteName()
	 *
	 * @since 1.0
	 */
	public function getParamDescription() {
		return Note::getNoteName($this->param1) . ' with amount ' . $this->param2;
	}

	/**
	 * @return int
	 * @uses  EventType::NOTE_AFTERTOUCH
	 *
	 * @since 1.0
	 */
	public function getType() {
		return EventType::NOTE_AFTERTOUCH;
	}

}

?>
