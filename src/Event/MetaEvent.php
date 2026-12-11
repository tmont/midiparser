<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Event;
use Tmont\Midi\Util\Util;

/**
 * Base class for all meta events
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Still missing meta events 0xF1-0xFE
 */
abstract class MetaEvent implements Parameterized, Event {
	/**
	 * The length in bytes of the data
	 */
	protected int $length;

	/**
	 * The content of the meta event
	 */
	protected string|array|null $data;

	public function __construct(string|array|null $data = null) {
		if (is_string($data)) {
			$this->length = strlen($data);
		} else if (is_array($data)) {
			$this->length = count($data);
		} else {
			$this->length = 0;
		}

		$this->data = $data;
	}

	/**
	 * Gets the length of this meta event in bytes
	 *
	 * @uses  Util::getDeltaByteSequence()
	 */
	public function getLength(): int {
		$lengthOfDelta = strlen(Util::getDeltaByteSequence($this->length));

		//meta event (0xFF), meta event type, length of delta, data
		return 1 + 1 + $lengthOfDelta + $this->length;
	}

	/**
	 * @uses  MetaEventType::getEventTypeName()
	 * @uses  Parameterized::getParamDescription()
	 * @uses  MetaEvent::getSubtype()
	 */
	public function __toString(): string {
		return MetaEventType::getEventTypeName($this->getSubtype()) . ': ' . $this->getParamDescription();
	}

	/**
	 * Gets the binary representation of this meta event
	 *
	 * @uses  Util::pack()
	 * @uses  Util::getDeltaByteSequence()
	 * @uses  MetaEvent::getSubtype()
	 * @uses  Event::getType()
	 */
	public function toBinary(): string {
		if (is_array($this->data)) {
			$data = '';
			foreach ($this->data as $datum) {
				$data .= Util::pack($datum);
			}
		} else {
			$data = $this->data;
		}

		return
			Util::pack($this->getType(), $this->getSubtype()) .
			Util::getDeltaByteSequence($this->length) .
			$data;
	}

	/**
	 * @return array [0] => meta subtype, [1] => length, [2] => data
	 * @uses  MetaEvent::getSubtype()
	 */
	public function getData(): array {
		return array(
			$this->getSubtype(),
			$this->length,
			$this->data,
		);
	}

	/**
	 * @uses  EventType::META
	 */
	public function getType(): int {
		return EventType::META;
	}

	/**
	 * Gets the meta event subtype for this event
	 */
	public abstract function getSubtype(): int;
}
