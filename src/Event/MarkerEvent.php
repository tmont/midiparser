<?php

/**
 * \Tmont\Midi\Event\MarkerEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents a marker meta event
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 * @todo       Document what this event actually does
 */
class MarkerEvent extends MetaEvent {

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
	 * @uses  MetaEventType::MARKER
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::MARKER;
	}

}

?>
