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
 * Represents events that are associated with a channel
 *
 * @package    Midi
 * @subpackage Event
 */
abstract class ChannelEvent implements Event, Parameterized {
	/**
	 * The channel this event is associated with (0-15)
	 */
	protected int $channel;
	protected int $param1;
	protected ?int $param2;
	private bool $isContinuation;

	/**
	 * @param int $channel 4-bit integer
	 * @param int $param1 8-bit integer
	 * @param ?int $param2 8-bit integer
	 * @param bool $isContinuation
	 *
	 */
	public function __construct(int $channel, int $param1, ?int $param2 = null, bool $isContinuation = false) {
		$this->channel = $channel;
		$this->param1 = $param1;
		$this->param2 = $param2;
		$this->isContinuation = $isContinuation;
	}

	/**
	 * @return string
	 * @uses    EventType::getEventName()
	 * @uses    Event::getType()
	 * @uses    Event::getParamDescription()
	 */
	public function __toString(): string {
		return EventType::getEventName($this->getType()) . ' (channel ' . $this->channel . '): ' . $this->getParamDescription();
	}

	/**
	 * @uses  Util::pack()
	 * @uses  ChannelEvent::isContinuation()
	 * @uses  Event::getType()
	 */
	public function toBinary(): string {
		$binary = ($this->isContinuation()) ? '' : Util::pack($this->getType() | $this->channel);
		$binary .= Util::pack($this->param1, $this->param2);
		return $binary;
	}

	/**
	 * @return array [0] => channel, [1] => param1, [2] => param2
	 */
	public function getData(): array {
		return array(
			$this->channel,
			$this->param1,
			$this->param2
		);
	}

	public function getLength(): int {
		return ($this->isContinuation) ? 2 : 3;
	}

	/**
	 * Sets whether this event is a continuation event
	 */
	public function setContinuation(bool $isContinuation): void {
		$this->isContinuation = $isContinuation;
	}

	/**
	 * Gets whether this event is a continuation event
	 */
	public function isContinuation(): bool {
		return $this->isContinuation;
	}
}
