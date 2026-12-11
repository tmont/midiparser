<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Represents the channel prefix meta event
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Document what this event actually does
 */
class ChannelPrefixEvent extends MetaEvent {

	/**
	 * @param int $channel Valid values: 0-15
	 */
	public function __construct(int $channel) {
		parent::__construct(array($channel));
	}

	public function getParamDescription(): string {
		return 'channel: ' . $this->data[0];
	}

	/**
	 * @uses  MetaEventType::CHANNEL_PREFIX
	 */
	public function getSubtype(): int {
		return MetaEventType::CHANNEL_PREFIX;
	}
}
