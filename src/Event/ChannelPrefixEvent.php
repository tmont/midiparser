<?php

/**
 * Tmont\Midi\Event\ChannelPrefixEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents the channel prefix meta event
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 * @todo       Document what this event actually does
 */
class ChannelPrefixEvent extends MetaEvent {

	/**
	 * Constructor
	 *
	 * @param int $channel Valid values: 0-15
	 * @since 1.0
	 *
	 */
	public function __construct($channel) {
		parent::__construct(array($channel));
	}

	/**
	 * @return string
	 * @since 1.0
	 *
	 */
	public function getParamDescription() {
		return 'channel: ' . $this->data[0];
	}

	/**
	 * @return int
	 * @uses  MetaEventType::CHANNEL_PREFIX
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::CHANNEL_PREFIX;
	}

}

?>
