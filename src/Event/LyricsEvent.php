<?php

/**
 * \Tmont\Midi\Event\LyricsEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

/**
 * Represents a lyrics meta event
 *
 * Lyrics events should be in the first track, and can
 * be spread out (using delta) to line up with the music.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class LyricsEvent extends MetaEvent {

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
	 * @uses  MetaEventType::LYRICS
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::LYRICS;
	}

}

?>
