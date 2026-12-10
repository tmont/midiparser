<?php

/**
 * \Tmont\Midi\Event\InstrumentNameEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents an instrument name meta event
 *
 * Allows you to name an instrument beyond its default MIDI name.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class InstrumentNameEvent extends MetaEvent {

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
	 * @uses  MetaEventType::INSTRUMENT_NAME
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::INSTRUMENT_NAME;
	}

}

?>
