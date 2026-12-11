<?php

/**
 * @package   Midi
 * @copyright © 2009 Tommy Montgomery
 */

namespace Tmont\Midi;

use Tmont\Midi\Event\MetaEventType;

/**
 * Represents a MIDI event (meta, sysex or channel), but NOT
 * the delta time associated with each event
 *
 * @package Midi
 */
interface Event extends Chunk {

	/**
	 * Gets the event type
	 *
	 * @see   EventType
	 * @see   MetaEventType
	 */
	public function getType(): int;
}
