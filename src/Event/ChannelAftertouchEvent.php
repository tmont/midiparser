<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents a channel aftertouch channel event
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Document what this event actually does
 */
class ChannelAftertouchEvent extends ChannelEvent {
	public function getParamDescription(): string {
		return 'aftertouch pressure [' . $this->param1 . ']';
	}

	/**
	 * @uses  EventType::CHANNEL_AFTERTOUCH
	 */
	public function getType(): int {
		return EventType::CHANNEL_AFTERTOUCH;
	}

	public function getLength(): int {
		return 2;
	}
}
