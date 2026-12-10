<?php

/**
 * \Tmont\Midi\Event\UnknownMetaEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents a meta event that is unsupported by the MIDI
 * specification
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class UnknownMetaEvent extends MetaEvent {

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
	 * @uses  MetaEventType::UNKNOWN
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::UNKNOWN;
	}

}

?>
