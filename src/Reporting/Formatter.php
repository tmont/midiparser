<?php

/**
 * \Tmont\Midi\Reporting\Formatter
 *
 * @package    Midi
 * @subpackage Reporting
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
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
 * Use in conjunction with {@link Printer}.
 *
 * @package    Midi
 * @subpackage Reporting
 * @since      1.0
 */
class Formatter {

	/**
	 * Constructor
	 *
	 * @since 1.0
	 */
	public function __construct() {
	}

	/**
	 * Before a file is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function beforeFile() {
	}

	/**
	 * Before a chunk is parsed
	 *
	 * @param Chunk $chunk
	 * @return string
	 * @since 1.0
	 *
	 */
	public function beforeChunk(Chunk $chunk) {
	}

	/**
	 * After a chunk is parsed
	 *
	 * @param Chunk $chunk
	 * @return string
	 * @since 1.0
	 *
	 */
	public function afterChunk(Chunk $chunk) {
	}

	/**
	 * Before a file header is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function beforeFileHeader(FileHeader $fileHeader) {
	}

	/**
	 * Formats a file header
	 *
	 * @param FileHeader $fileHeader
	 * @return string
	 * @since 1.0
	 *
	 */
	public function formatFileHeader(FileHeader $fileHeader) {
	}

	/**
	 * After a file header is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function afterFileHeader(FileHeader $fileHeader) {
	}

	/**
	 * Before a track is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function beforeTrack() {
	}

	/**
	 * Before a track header is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function beforeTrackHeader(TrackHeader $trackHeader) {
	}

	/**
	 * Formats a track header
	 *
	 * @param TrackHeader $trackHeader
	 * @return string
	 * @since 1.0
	 *
	 */
	public function formatTrackHeader(TrackHeader $trackHeader) {
	}

	/**
	 * After a track header is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function afterTrackHeader(TrackHeader $trackHeader) {
	}

	/**
	 * Before a delta time is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function beforeDelta(Delta $delta) {
	}

	/**
	 * Formts a delta time
	 *
	 * @param Delta $delta
	 * @return string
	 * @since 1.0
	 *
	 */
	public function formatDelta(Delta $delta) {
	}

	/**
	 * After a delta time is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function afterDelta(Delta $delta) {
	}

	/**
	 * Before an event is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function beforeEvent(Event $event) {
	}

	/**
	 * Formats an event
	 *
	 * @param Event $event
	 * @return string
	 * @since 1.0
	 *
	 */
	public function formatEvent(Event $event) {
	}

	/**
	 * After an event is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function afterEvent(Event $event) {
	}

	/**
	 * After a track is parsed
	 *
	 * @return string
	 * @since 1.0
	 *
	 */
	public function afterTrack() {
	}

	/**
	 * After a file is parsed
	 *
	 * @param float $parseTime The elapsed time for parsing in seconds
	 * @param float $totalTime The total time (parsing + formatting + printing) in seconds
	 * @return string
	 * @since 1.0
	 *
	 */
	public function afterFile($parseTime, $totalTime) {
	}

	/**
	 * Gets the post-print processor for this formatter
	 *
	 * @return PostProcessor
	 * @since 1.0
	 *
	 */
	public function getPostProcessor() {
		return new DefaultPostProcessor();
	}

}

?>
