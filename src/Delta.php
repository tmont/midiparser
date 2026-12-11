<?php

/**
 * @package   Midi
 * @copyright © 2009 Tommy Montgomery
 */

namespace Tmont\Midi;

use Tmont\Midi\Util\Util;

/**
 * Represents a variable-length delta time
 *
 * @package Midi
 */
class Delta implements Chunk {
	private int $ticks;

	/**
	 * @param int $ticks The number of MIDI clock ticks in this delta event
	 */
	public function __construct(int $ticks) {
		$this->ticks = $ticks;
	}

	/**
	 * @return array [0] => ticks
	 */
	public function getData(): array {
		return array($this->ticks);
	}

	/**
	 * @uses  Util::getDeltaByteSequence()
	 */
	public function toBinary(): string {
		return Util::getDeltaByteSequence($this->ticks);
	}

	public function __toString(): string {
		return 'Delta value: ' . $this->ticks;
	}

	/**
	 * @uses  Delta::toBinary()
	 */
	public function getLength(): int {
		return strlen($this->toBinary());
	}
}
