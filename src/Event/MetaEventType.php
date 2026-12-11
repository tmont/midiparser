<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Collection of constants representing the different
 * meta event types
 *
 * @package    Midi
 * @subpackage Event
 * @todo       Finish documentation
 */
final class MetaEventType {
	const SEQUENCE_NUMBER = 0x00;
	/**
	 * Adds generic text content to a track
	 */
	const TEXT_EVENT = 0x01;
	/**
	 * Adds a copyright notice to a track; should be in the
	 * first track chunk
	 */
	const COPYRIGHT_NOTICE = 0x02;
	/**
	 * Name of the track
	 */
	const TRACK_NAME = 0x03;
	const INSTRUMENT_NAME = 0x04;
	const LYRICS = 0x05;
	const MARKER = 0x06;
	const CUE_POINT = 0x07;
	const DEVICE_NAME = 0x09;
	/**
	 * Signifies the end of the track; should always be the
	 * last event of each track
	 */
	const END_OF_TRACK = 0x2F;
	const CHANNEL_PREFIX = 0x20;
	/**
	 * Sets the tempo
	 */
	const SET_TEMPO = 0x51;
	const SMPTE_OFFSET = 0x54;
	/**
	 * Sets the time signature
	 */
	const TIME_SIGNATURE = 0x58;
	/**
	 * Sets the key signature
	 */
	const KEY_SIGNATURE = 0x59;
	/**
	 * Sequencer specific events
	 */
	const SEQUENCER_SPECIFIC = 0x7F;
	const UNKNOWN = -1;

	private static array $eventNameMap = array(
		0x00 => 'Sequence Number',
		0x01 => 'Text Event',
		0x02 => 'Copyright Notice',
		0x03 => 'Track Name',
		0x04 => 'Instrument Name',
		0x05 => 'Lyrics',
		0x06 => 'Marker',
		0x07 => 'Cue Point',
		0x20 => 'Channel Prefix',
		0x2F => 'End of Track',
		0x51 => 'Set Tempo',
		0x54 => 'SMTPE Offset',
		0x58 => 'Time Signature',
		0x59 => 'Key Signature',
		0x7F => 'Sequencer Specific'
	);

	/**
	 * Gets the name of the event type
	 *
	 * @param int $eventType See <code>MetaEventType</code>
	 * @return string The friendly name of the event
	 * @todo  The name of this function is inconsistent with <code>EventType::getEventName()</code>
	 */
	public static function getEventTypeName(int $eventType): string {
		if (!isset(self::$eventNameMap[$eventType])) {
			return 'Unknown';
		}

		return self::$eventNameMap[$eventType];
	}
}

?>
