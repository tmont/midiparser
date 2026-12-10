<?php

/**
 * Tmont\Midi\Event\CopyrightNoticeEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents the copyright notice meta event
 *
 * This event should always have a delta time of zero
 * and be in the first track.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class CopyrightNoticeEvent extends MetaEvent {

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
	 * @uses  MetaEventType::COPYRIGHT_NOTICE
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::COPYRIGHT_NOTICE;
	}

}

?>
