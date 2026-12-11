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
 * Represents a system exclusive event
 *
 * These events are exclusive to the (duh) system. Meaning,
 * each manufacturer can use these events in whatever way
 * they choose.
 *
 * @package    Midi
 * @subpackage Event
 */
class SystemExclusiveEvent implements Event {
	protected array $data;

	/**
	 * Length of the data
	 */
	protected int $length;

	public function __construct(array $data) {
		$this->length = count($data);
		$this->data = $data;
	}

	/**
	 * @uses  Util::getDeltaByteSequence()
	 */
	public function getLength(): int {
		$lengthOfDelta = strlen(Util::getDeltaByteSequence($this->length));

		//sysex event (0xF0), length of data, data
		return 1 + $lengthOfDelta + $this->length;
	}

	/**
	 * @uses  EventType::getEventName()
	 * @uses  Event::getType()
	 */
	public function __toString(): string {
		return EventType::getEventName($this->getType()) . ': manufacturer dependent';
	}

	/**
	 * @uses  Util::getDeltaByteSequence()
	 * @uses  Event::getType()
	 * @uses  Util::pack()
	 */
	public function toBinary(): string {
		$delta = Util::getDeltaByteSequence($this->length);
		return Util::pack($this->getType()) . $delta . implode('', $this->data);
	}

	/**
	 * Gets whether this is a divided system exclusive event
	 *
	 * In order to avoid delays in playback with very long
	 * sysex events, normal sysex events can be broken up into
	 * several divided events.
	 *
	 * @uses  SystemExclusiveEvent::isNormal()
	 * @see   SystemExclusiveEvent::isNormal()
	 *
	 */
	public function isDivided(): bool {
		return !$this->isNormal();
	}

	/**
	 * Gets whether this is a normal system exclusive event
	 *
	 * Normal sysex events are signified by the last byte of data
	 * being 0xF7.
	 *
	 * @uses  Util::pack()
	 * @see   SystemExclusiveEvent::isDivided()
	 */
	public function isNormal(): bool {
		$byte = end($this->data);
		reset($this->data);
		return $byte === Util::pack(0xF7);
	}

	public function getData(): array {
		return $this->data;
	}

	/**
	 * @uses  EventType::SYSTEM_EXCLUSIVE
	 */
	public function getType(): int {
		return EventType::SYSTEM_EXCLUSIVE;
	}

}

?>
