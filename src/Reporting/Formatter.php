<?php

/** @noinspection PhpUnusedParameterInspection */

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Reporting;

use Tmont\Midi\Chunk;
use Tmont\Midi\Delta;
use Tmont\Midi\FileHeader;
use Tmont\Midi\TrackHeader;
use Tmont\Midi\Event;

/**
 * Default (empty) class for formatting parse results
 *
 * Use in conjunction with a <code>Printer</code> object.
 *
 * @package    Midi
 * @subpackage Reporting
 */
class Formatter {
	public function __construct() {}

	/**
	 * Before a file is parsed
	 */
	public function beforeFile(array $stats): string {
		return '';
	}

	/**
	 * Before a chunk is parsed
	 */
	public function beforeChunk(Chunk $chunk, array $stats): string {
		return '';
	}

	/**
	 * After a chunk is parsed
	 */
	public function afterChunk(Chunk $chunk, array $stats): string {
		return '';
	}

	/**
	 * Before a file header is parsed
	 */
	public function beforeFileHeader(FileHeader $fileHeader, array $stats): string {
		return '';
	}

	/**
	 * Formats a file header
	 */
	public function formatFileHeader(FileHeader $fileHeader, array $stats): string {
		return '';
	}

	/**
	 * After a file header is parsed
	 */
	public function afterFileHeader(FileHeader $fileHeader, array $stats): string {
		return '';
	}

	/**
	 * Before a track is parsed
	 */
	public function beforeTrack(array $stats): string {
		return '';
	}

	/**
	 * Before a track header is parsed
	 */
	public function beforeTrackHeader(TrackHeader $trackHeader, array $stats): string {
		return '';
	}

	/**
	 * Formats a track header
	 */
	public function formatTrackHeader(TrackHeader $trackHeader, array $stats): string {
		return '';
	}

	/**
	 * After a track header is parsed
	 */
	public function afterTrackHeader(TrackHeader $trackHeader, array $stats): string {
		return '';
	}

	/**
	 * Before a delta time is parsed
	 */
	public function beforeDelta(Delta $delta, array $stats): string {
		return '';
	}

	/**
	 * Formats a delta time
	 */
	public function formatDelta(Delta $delta, array $stats): string {
		return '';
	}

	/**
	 * After a delta time is parsed
	 */
	public function afterDelta(Delta $delta, array $stats): string {
		return '';
	}

	/**
	 * Before an event is parsed
	 */
	public function beforeEvent(Event $event, array $stats): string {
		return '';
	}

	/**
	 * Formats an event
	 */
	public function formatEvent(Event $event, array $stats): string {
		return '';
	}

	/**
	 * After an event is parsed
	 */
	public function afterEvent(Event $event, array $stats): string {
		return '';
	}

	/**
	 * After a track is parsed
	 */
	public function afterTrack(array $stats): string {
		return '';
	}

	/**
	 * After a file is parsed
	 *
	 * @param float $parseTime The elapsed time for parsing in seconds
	 * @param float $totalTime The total time (parsing + formatting + printing) in seconds
	 */
	public function afterFile(float $parseTime, float $totalTime, array $stats): string {
		return '';
	}

	/**
	 * Gets the post-print processor for this formatter
	 */
	public function getPostProcessor(): PostProcessor {
		return new DefaultPostProcessor();
	}
}
