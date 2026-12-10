<?php

/**
 * Tmont\Midi\Event
 *
 * @package   Midi
 * @copyright � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since     1.0
 */

namespace Tmont\Midi;

/**
 * Represents a MIDI event (meta, sysex or channel), but NOT
 * the delta time associated with each event
 *
 * @package Midi
 * @since   1.0
 */
interface Event extends Chunk {

	/**
	 * Gets the event type
	 *
	 * @return  int
	 * @see   EventType
	 *
	 * @since 1.0
	 */
	public function getType();

}

?>
