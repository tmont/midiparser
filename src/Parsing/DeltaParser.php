<?php

/**
 * @package   Midi
 * @copyright © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Parsing;

use Tmont\Midi\Chunk;
use Tmont\Midi\Delta;

/**
 * Class for parsing delta times
 *
 * @package Midi
 */
class DeltaParser extends Parser {

	/**
	 * Creates a Delta object
	 *
	 * @param int $ticks The number of MIDI clock ticks
	 */
	public function getDeltaChunk(int $ticks): Delta {
		return new Delta($ticks);
	}

	/**
	 * @uses  DeltaParser::getDeltaChunk()
	 * @uses  Parser::getDelta()
	 */
	public function parse(): Chunk {
		return $this->getDeltaChunk($this->getDelta());
	}
}
