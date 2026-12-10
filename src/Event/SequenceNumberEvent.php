<?php

/**
 * \Tmont\Midi\Event\SequenceNumberEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents a sequence number meta event
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 * @todo       Document what this event actually does
 */
class SequenceNumberEvent extends MetaEvent {

	/**
	 * Constructor
	 *
	 * @param int $msb The most significant bits
	 * @param int $lsb The least significant bits
	 * @since 1.0
	 *
	 */
	public function __construct($msb, $lsb) {
		parent::__construct(array($msb, $lsb));
	}

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function getParamDescription() {
		return 'most significant bits: ' . $this->data[0] . ', least significant bits: ' . $this->data[1];
	}

	/**
	 * @return int
	 * @uses  MetaEventType::SEQUENCE_NUMBER
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::SEQUENCE_NUMBER;
	}

}

?>
