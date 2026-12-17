<?php

/**
 * @package    Midi
 * @subpackage Parsing
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Parsing;

use Tmont\Midi\Chunk;
use Tmont\Midi\Util\Util;
use SplFileObject;

/**
 * Base parsing class
 *
 * @package    Midi
 * @subpackage Parsing
 */
abstract class Parser {
	/**
	 * The current state of the parser
	 *
	 * @see ParseState
	 */
	private int $state;

	/**
	 * The file to parse
	 */
	protected ?SplFileObject $file;

	public function __construct() {
		$this->file = null;
		$this->state = ParseState::EOF;
	}

	/**
	 * Creates a file object suitable for <code>load()</code>
	 */
	public function createFileObject(string $file): SplFileObject {
		return new SplFileObject($file, 'rb');
	}

	/**
	 * Loads a file to be parsed
	 *
	 * @param string|SplFileObject $file A file path, or an SplFileObject opened in "rb" mode
	 * @uses  Parser::createFileObject()
	 * @uses  Parser::afterLoad()
	 */
	public function load(string|SplFileObject $file): void {
		if (!($file instanceof SplFileObject)) {
			$file = $this->createFileObject($file);
		}

		$this->file = $file;
		$this->afterLoad();
	}

	/**
	 * Sets the buffer stream to read from
	 *
	 * @uses  Parser::afterSetFile()
	 */
	public function setFile(SplFileObject $file): void {
		$this->file = $file;
		$this->afterSetFile();
	}

	public function getFile(): SplFileObject | null {
		return $this->file;
	}

	/**
	 * Gets the current parse state
	 *
	 * The default is <code>ParseState::EOF</code>.
	 *
	 * @return int One of the <code>ParseState</code> constants
	 */
	public function getState(): int {
		return $this->state;
	}

	/**
	 * Sets the current parse state
	 *
	 * @param int $state See <code>ParseState</code>
	 */
	protected function setState(int $state): void {
		$this->state = $state;
	}

	/**
	 * Reads $count bytes from the buffer stream
	 *
	 * @param int $count The number of bytes to read
	 * @param bool $throwOnEof Whether to throw a <code>ParseException</code> if EOF is encountered
	 * @throws ParseException If EOF is encountered unexpectedly and $throwOnEof is true
	 */
	protected function read(int $count, bool $throwOnEof = false): ?string {
		$data = null;
		while ($this->file->valid() && $count--) {
			$data .= $this->file->fgetc();
		}

		if ($count > 0 && $throwOnEof) {
			throw new ParseException('Unexpected EOF');
		}

		return $data;
	}

	/**
	 * Reads a delta time from the buffer stream
	 *
	 * @return int The number of clock ticks in the delta time
	 * @throws ParseException
	 * @uses  Util::unpack()
	 * @uses  Util::getTicksFromDeltaByteSequence()
	 * @uses  Parser::read()
	 */
	protected function getDelta(): int {
		$byte = $this->read(1, true);
		$value = Util::unpack($byte);
		$delta = '';
		while ($this->file->valid() && $value[0] > 0x7F) {
			$delta .= $byte;
			$byte = $this->read(1);
			$value = Util::unpack($byte);
		}

		if ($byte !== null) {
			$delta .= $byte;
		}

		return Util::getTicksFromDeltaByteSequence($delta);
	}

	/**
	 * Called after <code>load()</code>
	 */
	protected function afterLoad() {}

	/**
	 * Called after <code>setFile()</code>
	 */
	protected function afterSetFile() {}

	/**
	 * Parses the buffer stream and returns the next chunk
	 */
	public abstract function parse(): ?Chunk;
}
