<?php

/**
 * @package    Midi
 * @subpackage Emit
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Emit;

use Tmont\Midi\Util\Timer;
use Tmont\Midi\FileHeader;
use Tmont\Midi\MidiException;
use SplFileObject;

/**
 * Represents a MIDI file
 *
 * @package    Midi
 * @subpackage Emit
 */
class File {

	/**
	 * Collection of tracks
	 */
	private array $tracks;
	private int $timeDivision;
	private ?int $format;

	public function __construct(int $timeDivision, ?int $format = null) {
		$this->tracks = array();
		$this->timeDivision = $timeDivision;
		$this->format = $format;
	}

	/**
	 * Gets the binary data for the MIDI file
	 *
	 * @throws MidiException
	 * @uses  FileHeader::toBinary()
	 * @uses  Track::getData()
	 * @uses  File::createFileHeader()
	 */
	public function getData(): string {
		$numTracks = count($this->tracks);
		if ($numTracks === 0) {
			throw new MidiException('No tracks have been added');
		}

		if ($this->format === null) {
			if ($numTracks > 1) {
				$this->format = 1;
			} else {
				$this->format = 0;
			}
		}

		if ($this->format === 0 && $numTracks > 1) {
			throw new MidiException('Cannot have multiple tracks in MIDI format 0');
		}

		$data = $this->createFileHeader($this->format, $numTracks, $this->timeDivision)->toBinary();
		foreach ($this->tracks as $track) {
			$data .= $track->getData();
		}

		return $data;
	}

	/**
	 * Saves the MIDI file to the specified file
	 *
	 * @param SplFileObject|string $file A file path, or a file object opened in "wb" mode
	 * @return int The amount of data that was written
	 * @throws MidiException
	 * @uses  File::createFileObject()
	 * @uses  File::getData()
	 */
	public function save(string | SplFileObject $file): int {
		if (!($file instanceof SplFileObject)) {
			$file = $this->createFileObject($file);
		}

		$data = $this->getData();
		$file->fwrite($data, strlen($data));
		return strlen($data);
	}

	/**
	 * Creates a file object in "wb" mode suitable for <code>save()</code>
	 *
	 * @param string $file A file path
	 */
	public function createFileObject($file): SplFileObject {
		return new SplFileObject($file, 'wb');
	}

	/**
	 * Creates a file header chunk
	 *
	 * @param int $format The MIDI file format
	 * @param int $numTracks The number of tracks in the file
	 * @param int $timeDivision The number of MIDI clock ticks per quarter note
	 *
	 */
	public function createFileHeader(int $format, int $numTracks, int $timeDivision): FileHeader {
		return new FileHeader($format, $numTracks, $timeDivision);
	}

	/**
	 * Gets a timer for the file's time division
	 */
	public function getTimer(): Timer {
		return new Timer($this->timeDivision);
	}

	/**
	 * Appends a track to the file
	 */
	public function addTrack(Track $track): static {
		$this->tracks[] = $track;
		return $this;
	}
}
