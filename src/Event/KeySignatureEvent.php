<?php

/**
 * \Tmont\Midi\Event\KeySignatureEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Key;

/**
 * Represents a set key signature event
 *
 * This event sets the key signature for the song. It should
 * always be in the first track. There can be multiple key
 * signature events per song.
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 */
class KeySignatureEvent extends MetaEvent {

	/**
	 * @param int $accidentals 256 - # of flats, 0 + # of sharps
	 * @param int $mode 0 for major, 1 for minor
	 * @since 1.0
	 *
	 */
	public function __construct($accidentals, $mode) {
		parent::__construct(array($accidentals, $mode));
	}

	/**
	 * @return string
	 * @uses  Key::getKeySignature()
	 *
	 * @since 1.0
	 */
	public function getParamDescription() {
		$key = Key::getKeySignature($this->data[0], $this->data[1]);
		return $key;
	}

	/**
	 * @return int
	 * @uses  MetaEventType::KEY_SIGNATURE
	 *
	 * @since 1.0
	 */
	public function getSubtype() {
		return MetaEventType::KEY_SIGNATURE;
	}

}

?>
