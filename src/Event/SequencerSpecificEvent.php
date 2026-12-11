<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a sequencer specific meta event
 *
 * These events provide ways for the MIDI sequencer to communicate
 * with the MIDI device. Their data is manufacturer specific.
 *
 * @package    Midi
 * @subpackage Event
 */
class SequencerSpecificEvent extends MetaEvent {
	public function getParamDescription(): string {
		return 'read the manufacturer\'s manual';
	}

	/**
	 * @uses  MetaEventType::SEQUENCER_SPECIFIC
	 */
	public function getSubtype(): int {
		return MetaEventType::SEQUENCER_SPECIFIC;
	}
}
