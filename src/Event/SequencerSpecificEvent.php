<?php

/**
 * \Tmont\Midi\Event\SequencerSpecificEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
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
 * @since      1.0
 */
class SequencerSpecificEvent extends MetaEvent {

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function getParamDescription() {
		return 'read the manufacturer\'s manual';
	}

	/**
	 * @return int
	 * @uses  MetaEventType::SEQUENCER_SPECIFIC
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::SEQUENCER_SPECIFIC;
	}

}

?>
