<?php

/**
 * @package    Midi
 * @subpackage Parsing
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Parsing;

use InvalidArgumentException;
use Tmont\Midi\Chunk;
use Tmont\Midi\FileHeader;
use Tmont\Midi\MidiException;
use Tmont\Midi\Util\Util;

/**
 * Class for parsing MIDI files
 *
 * @package    Midi
 * @subpackage Parsing
 */
class FileParser extends Parser {
	private TrackParser $trackParser;

	/**
	 * The number of tracks parsed thus far
	 */
	private int $tracksParsed;

	/**
	 * The number of tracks expected to be parsed
	 */
	private int $tracksExpected;

	private bool $throwOnExpectedEOF = true;

	/**
	 * The parse state is initialized to <code>ParseState::FILE_HEADER</code>
	 *
	 * @param ?TrackParser $trackParser
	 * @uses  Parser::setState()
	 *
	 */
	public function __construct(?TrackParser $trackParser = null) {
		parent::__construct();
		$this->trackParser = ($trackParser === null) ? new TrackParser() : $trackParser;
		$this->tracksParsed = 0;
		$this->tracksExpected = 0;

		$this->setState(ParseState::FILE_HEADER);
	}

	/**
	 * Gets the number of tracks that have been parsed so far
	 *
	 * @return int
	 */
	public function getTracksParsed(): int {
		return $this->tracksParsed;
	}

	/**
	 * Gets the number of tracks that should be in the MIDI file
	 *
	 * @return int
	 */
	public function getTracksExpected(): int {
		return $this->tracksExpected;
	}

	/**
	 * @uses  TrackParser::setFile()
	 */
	protected function afterLoad(): void {
		$this->trackParser->setFile($this->file);
	}

	/**
	 * Gets the raw binary file header
	 *
	 * @uses  Parser::read()
	 * @uses  FileHeader::LENGTH
	 */
	protected function getRawFileHeader(): string {
		return $this->read(FileHeader::LENGTH, true);
	}

	public function setThrowOnExpectedEOF(bool $throw): void {
		$this->throwOnExpectedEOF = $throw;
	}

	/**
	 * Parses the given file header
	 *
	 * @param string $header Binary string
	 * @throws ParseException if the file header is not a valid MIDI file header
	 * @throws InvalidArgumentException If the provided data is not the correct size (<code>FileHeader::LENGTH</code>)
	 * @uses  FileHeader::LENGTH
	 * @uses  Util::unpack()
	 */
	public function parseFileHeader(string $header): FileHeader {
		if (strlen($header) !== FileHeader::LENGTH) {
			throw new InvalidArgumentException('MIDI file header must be ' . FileHeader::LENGTH . ' bytes');
		}

		$id = Util::unpack(substr($header, 0, 4));
		$chunkSize = Util::unpack(substr($header, 4, 4));
		$format = Util::unpack(substr($header, 8, 2));
		$tracks = Util::unpack(substr($header, 10, 2));
		$timeDivision = Util::unpack(substr($header, 12, 2));

		if ($id !== array(0x4D, 0x54, 0x68, 0x64)) {
			throw new ParseException('Invalid file header, expected byte sequence [4D 54 68 64]');
		}
		if ($chunkSize !== array(0x00, 0x00, 0x00, 0x06)) {
			throw new ParseException('File header chunk size must be [00 00 00 06]');
		}

		$format = ($format[0] << 8) | $format[1];
		$timeDivision = ($timeDivision[0] << 8) | $timeDivision[1];
		$tracks = ($tracks[0] << 8) | $tracks[1];

		if ($format !== 0 && $format !== 1 && $format !== 2) {
			throw new ParseException('MIDI file format must be 0, 1 or 2 (got ' . $format . ')');
		}

		return new FileHeader($format, $tracks, $timeDivision);
	}

	/**
	 * @throws ParseException If EOF is encountered unexpectedly
	 * @throws StateException If the internal parse state gets out of sync
	 * @throws MidiException
	 * @uses  FileParser::parseFileHeader()
	 * @uses  FileParser::getRawFileHeader()
	 * @uses  Chunk::getData()
	 * @uses  TrackParser::parse()
	 * @uses  TrackParser::getState()
	 * @uses  Parser::getState()
	 */
	public function parse(): ?Chunk {
		$chunk = null;
		$state = $this->getState();
		switch ($state) {
			case ParseState::FILE_HEADER:
				$chunk = $this->parseFileHeader($this->getRawFileHeader());
				list(, $numTracks,) = $chunk->getData();
				$this->tracksExpected = $numTracks;
				$this->setState(ParseState::TRACK_HEADER);
				break;
			case ParseState::TRACK_HEADER:
			case ParseState::EVENT:
			case ParseState::DELTA:
				$chunk = $this->trackParser->parse();
				$newState = $this->trackParser->getState();

				if ($newState === ParseState::TRACK_HEADER) {
					$this->tracksParsed++;
					if ($this->getTracksParsed() >= $this->getTracksExpected()) {
						$newState = ParseState::EOF;
					}
				}

				$this->setState($newState);
				break;
			case ParseState::EOF:
				//the pointer is not beyond the buffer length at this point
				//one more should push it over the edge
				$c = $this->file->fgetc();
				if (!$this->file->eof() && $this->throwOnExpectedEOF) {
					throw new ParseException('Expected EOF: got byte "0x' . dechex(ord($c)) . '"');
				}
				break;
			default:
				throw new StateException('Unknown parse state: ' . $state);
		}

		return $chunk;
	}
}
