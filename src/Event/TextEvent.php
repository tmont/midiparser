<?php

/**
 * \Tmont\Midi\Event\TextEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents a text meta event
 *
 * This event just provides a means of inserting whatever text
 * one wants into a track.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class TextEvent extends MetaEvent {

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
	 * @uses  MetaEventType::TEXT_EVENT
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::TEXT_EVENT;
	}

}

?>
