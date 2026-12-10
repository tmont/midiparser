<?php

/**
 * Tmont\Midi\Event\EndOfTrackEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents an end of track meta event
 *
 * This event should only ever appear as the last event of
 * a track. Every track should end with one of these events.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class EndOfTrackEvent extends MetaEvent {

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function getParamDescription() {
		return '';
	}

	/**
	 * @return int
	 * @uses  MetaEventType::END_OF_TRACK
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::END_OF_TRACK;
	}

}

?>
