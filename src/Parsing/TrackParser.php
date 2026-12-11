<?php

/**
 * @package    Midi
 * @subpackage Parsing
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Parsing;

use Tmont\Midi\Chunk;
use Tmont\Midi\Event;
use Tmont\Midi\MidiException;
use Tmont\Midi\TrackHeader;
use Tmont\Midi\Util\Util;
use InvalidArgumentException;

/**
 * Class for parsing MIDI tracks
 *
 * The parse state is initialized to <code>ParseState::TRACK_HEADER</code>.
 *
 * @package    Midi
 * @subpackage Parsing
 */
class TrackParser extends Parser {
	private EventParser $eventParser;
	private DeltaParser $deltaParser;

	/**
	 * The expected length of the track in bytes
	 */
	private int $expectedTrackLength;

	/**
	 * The number of bytes that have been parsed so far
	 */
	private int $parsedTrackLength;

	/**
	 * @uses  Parser::setState()
	 * @uses  ParseState::TRACK_HEADER
	 */
	public function __construct(?EventParser $eventParser = null, ?DeltaParser $deltaParser = null) {
		parent::__construct();
		$this->eventParser = $eventParser ?: new EventParser();
		$this->deltaParser = $deltaParser ?: new DeltaParser();
		$this->expectedTrackLength = 0;
		$this->parsedTrackLength = 0;

		$this->setState(ParseState::TRACK_HEADER);
	}

	/**
	 * Gets the expected length of the track in bytes
	 */
	public function getExpectedTrackLength(): int {
		return $this->expectedTrackLength;
	}

	/**
	 * Gets the total number of bytes that have already been
	 * parsed in the track
	 */
	public function getParsedTrackLength(): int {
		return $this->parsedTrackLength;
	}

	/**
	 * Gets the raw binary track header
	 *
	 * @uses  Parser::read()
	 * @uses  TrackHeader::LENGTH
	 */
	protected function getRawTrackHeader(): string {
		return $this->read(TrackHeader::LENGTH, true);
	}

	/**
	 * Parses the given track header
	 *
	 * @throws ParseException if the header is invalid
	 * @throws InvalidArgumentException If the provided header data is invalid
	 * @uses  TrackHeader::LENGTH
	 * @uses  Util::unpack()
	 */
	public function parseTrackHeader(string $header): TrackHeader {
		if (strlen($header) !== TrackHeader::LENGTH) {
			throw new InvalidArgumentException('Track header must be ' . TrackHeader::LENGTH . ' bytes');
		}

		$id = Util::unpack(substr($header, 0, 4));
		$size = array_reverse(Util::unpack(substr($header, 4)));

		if ($id !== array(0x4D, 0x54, 0x72, 0x6B)) {
			throw new ParseException('Invalid track header, expected [4D 54 72 6B]');
		}

		$shift = 0;
		$trackSize = 0;
		foreach ($size as $byte) {
			$trackSize |= ($byte << $shift);
			$shift += 8;
		}

		return new TrackHeader($trackSize);
	}

	/**
	 * @uses  EventParser::setFile()
	 * @uses  DeltaParser::setFile()
	 */
	protected function afterSetFile(): void {
		$this->eventParser->setFile($this->file);
		$this->deltaParser->setFile($this->file);
	}

	/**
	 * @throws ParseException If the end of the track occurs unexpectedly
	 * @throws StateException If the internal parser is out of sync
	 * @throws MidiException
	 * @uses  TrackParser::parseTrackHeader()
	 * @uses  TrackParser::getRawTrackHeader()
	 * @uses  Parser::setState()
	 * @uses  TrackParser::getParsedTrackLength()
	 * @uses  TrackParser::getExpectedTrackLength()
	 * @uses  TrackHeader::getSize()
	 * @uses  DeltaParser::parse()
	 * @uses  Chunk::getLength()
	 * @uses  EventParser::parse()
	 * @uses  TrackParser::checkTrackLength()
	 */
	public function parse(): Chunk {
		$state = $this->getState();
		switch ($state) {
			case ParseState::TRACK_HEADER:
				$chunk = $this->parseTrackHeader($this->getRawTrackHeader());
				$this->parsedTrackLength = 0;
				$this->expectedTrackLength = $chunk->getSize();
				$this->setState(ParseState::DELTA);
				break;
			case ParseState::DELTA:
				$chunk = $this->deltaParser->parse();
				$this->setState(ParseState::EVENT);
				$this->checkTrackLength($chunk->getLength());
				break;
			case ParseState::EVENT:
				$chunk = $this->eventParser->parse();
				$this->checkTrackLength($chunk->getLength());
				if ($this->getParsedTrackLength() === $this->getExpectedTrackLength()) {
					if (!($chunk instanceof Event\EndOfTrackEvent)) {
						throw new ParseException('Expected end of track');
					} else {
						$this->setState(ParseState::TRACK_HEADER);
					}
				} else {
					$this->setState(ParseState::DELTA);
				}
				break;
			default:
				throw new StateException('Invalid state: ' . $state);
		}

		return $chunk;
	}

	/**
	 * Verifies that the track length does not exceed its
	 * expected length
	 *
	 * @param int $length The number of bytes to add to the parsed track bytes
	 * @throws ParseException if the track length exceeds its expected length
	 * @uses TrackParser::getExpectedTrackLength()
	 * @uses TrackParser::getParsedTrackLength()
	 * @todo  The parsed track length increment shouldn't happen here
	 */
	protected function checkTrackLength(int $length): void {
		$this->parsedTrackLength += $length;
		$expectedLength = $this->getExpectedTrackLength();
		$parsedLength = $this->getParsedTrackLength();
		if ($parsedLength > $expectedLength) {
			throw new ParseException('Track data exceeds expected length (' . $parsedLength . '/' . $expectedLength . ')');
		}
	}
}
