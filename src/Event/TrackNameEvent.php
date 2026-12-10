<?php

/**
 * \Tmont\Midi\Event\TrackNameEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents a track name meta event
 *
 * This event just names the track. There should only be
 * one per track.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class TrackNameEvent extends MetaEvent {

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function getParamDescription() {
		return $this->data;
	}

	/**
	 * @return int
	 * @uses  MetaEventType::TRACK_NAME
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::TRACK_NAME;
	}

}

?>
