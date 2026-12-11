<?php

/**
 * @package    Midi
 * @subpackage Parsing
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Parsing;

/**
 * Represents the current state during parsing
 *
 * @package    Midi
 * @subpackage Parsing
 */
final class ParseState {

	/**
	 * The next chunk is expected to be a file header
	 */
	const FILE_HEADER = 0;

	/**
	 * The next chunk is expected to be a track header
	 */
	const TRACK_HEADER = 1;

	/**
	 * The next chunk is expected to be a delta time
	 */
	const DELTA = 2;

	/**
	 * The next chunk is expected to be a MIDI event
	 */
	const EVENT = 3;

	/**
	 * Parsing done, the end of the file is expected
	 */
	const EOF = 4;
}
