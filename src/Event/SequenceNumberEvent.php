<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a sequence number meta event
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Document what this event actually does
 */
class SequenceNumberEvent extends MetaEvent {
	/**
	 * @param int $msb The most significant bits
	 * @param int $lsb The least significant bits
	 */
	public function __construct(int $msb, int $lsb) {
		parent::__construct(array($msb, $lsb));
	}

	public function getParamDescription(): string {
		return 'most significant bits: ' . $this->data[0] . ', least significant bits: ' . $this->data[1];
	}

	/**
	 * @uses  MetaEventType::SEQUENCE_NUMBER
	 */
	public function getSubtype(): int {
		return MetaEventType::SEQUENCE_NUMBER;
	}
}
