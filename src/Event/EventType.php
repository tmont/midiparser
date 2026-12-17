<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use InvalidArgumentException;

/**
 * Represents the different MIDI events that can be fired in a track
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 * @todo       Finish documentation
 */
final class EventType {
	/**
	 * Turns a note off for a particular channel
	 */
	const int NOTE_OFF = 0x80;
	/**
	 * Turns a note on for a particular channel
	 */
	const int NOTE_ON = 0x90;
	const int NOTE_AFTERTOUCH = 0xA0;
	/**
	 * Change to a controller for a particular channel
	 */
	const int CONTROLLER = 0xB0;
	/**
	 * Changes a program (e.g. instrument for a channel)
	 */
	const int PROGRAM_CHANGE = 0xC0;
	const int CHANNEL_AFTERTOUCH = 0xD0;
	/**
	 * Bends the pitch for a particular channel
	 */
	const int PITCH_BEND = 0xE0;
	/**
	 * System exclusive event
	 */
	const int SYSTEM_EXCLUSIVE = 0xF0;
	/**
	 * Reserved event
	 */
	const int UNDEFINED1 = 0xF1;
	const int SONG_POSITION_POINTER = 0xF2;
	/**
	 * Selects a song
	 */
	const int SONG_SELECT = 0xF3;
	/**
	 * Reserved event
	 */
	const int UNDEFINED2 = 0xF4;
	/**
	 * Reserved event
	 */
	const int UNDEFINED3 = 0xF5;
	const int TUNE_REQUEST = 0xF6;
	const int AUTHORIZATION = 0xF7;
	const int TIMING_CLOCK = 0xF8;
	/**
	 * Reserved event
	 */
	const int UNDEFINED4 = 0xF9;
	/**
	 * Starts a sequence
	 */
	const int SEQUENCE_START = 0xFA;
	/**
	 * Continues a previously stopped sequence
	 */
	const int SEQUENCE_CONTINUE = 0xFB;
	/**
	 * Stops a sequence
	 */
	const int SEQUENCE_STOP = 0xFC;
	/**
	 * Reserved event
	 */
	const int UNDEFINED5 = 0xFD;
	const int ACTIVE_SENSING = 0xFE;
	/**
	 * Represents a meta event
	 */
	const int META = 0xFF;

	private static array $eventNameMap = array(
		0x80 => 'Note Off',
		0x90 => 'Note On',
		0xA0 => 'Note Aftertouch',
		0xB0 => 'Controller',
		0xC0 => 'Program Change',
		0xD0 => 'Channel Aftertouch',
		0xE0 => 'Pitch Bend',
		0xF0 => 'System Exclusive',
		0xF1 => 'Undefined',
		0xF2 => 'Song Position Pointer',
		0xF3 => 'Song Select',
		0xF4 => 'Undefined',
		0xF5 => 'Undefined',
		0xF6 => 'Tune Request',
		0xF7 => 'Authorization',
		0xF8 => 'Timing Clock',
		0xF9 => 'Undefined',
		0xFA => 'Sequence Start',
		0xFB => 'Sequence Continue',
		0xFC => 'Sequence Stop',
		0xFD => 'Undefined',
		0xFE => 'Active Sensing',
		0xFF => 'Meta'
	);

	/**
	 * @param int $event One of the \Tmont\Midi\EventType constants
	 * @return string The friendly name of the event
	 * @throws InvalidArgumentException
	 */
	public static function getEventName(int $event): string {
		if (!isset(self::$eventNameMap[$event])) {
			throw new InvalidArgumentException("1st argument must be one of the EventType constants, received \"{$event}\"");
		}

		return self::$eventNameMap[$event];
	}
}
