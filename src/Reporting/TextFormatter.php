<?php

/**
 * \Tmont\Midi\Reporting\TextFormatter
 *
 * @package    Midi
 * @subpackage Reporting
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Reporting;

use Tmont\Midi\Delta;
use Tmont\Midi\FileHeader;
use Tmont\Midi\TrackHeader;
use Tmont\Midi\Event;

/**
 * Formats parse results in plaintext
 *
 * @package    Midi
 * @subpackage Reporting
 * @since      1.0
 */
class TextFormatter extends Formatter {

	/**
	 * The indentation string
	 *
	 * @var string
	 */
	protected $indent;

	/**
	 * The number of the current track
	 *
	 * @var int
	 */
	protected $currentTrack;

	/**
	 * Constructor
	 *
	 * @since 1.0
	 */
	public function __construct() {
		$this->indent = '';
		$this->currentTrack = 1;
	}

	/**
	 * Centralized place to output text
	 *
	 * @param string $text
	 * @since 1.0
	 *
	 */
	protected function formatText($text) {
		return $this->indent . $text . "\n";
	}

	/**
	 * Increases the indentation
	 *
	 * @since 1.0
	 */
	protected function increaseIndent() {
		$this->indent .= '  ';
	}

	/**
	 * Decreases the indentation
	 *
	 * @since 1.0
	 */
	protected function decreaseIndent() {
		$this->indent = substr($this->indent, 0, -2);
	}

	/**
	 * @return string
	 * @uses  formatText()
	 * @uses  increaseIndent()
	 *
	 * @since 1.0
	 */
	public function beforeFile() {
		$text = $this->formatText('---- FILE START ----');
		$this->increaseIndent();
		return $text;
	}

	/**
	 * @return string
	 * @uses  formatText()
	 * @uses  increaseIndent()
	 *
	 * @since 1.0
	 */
	public function beforeFileHeader(FileHeader $fileHeader) {
		$text = $this->formatText('---- FILE HEADER ----');
		$this->increaseIndent();
		return $text;
	}

	/**
	 * @param FileHeader $fileHeader
	 * @return string
	 * @uses  formatText()
	 *
	 * @since 1.0
	 * @uses  FileHeader::getData()
	 */
	public function formatFileHeader(FileHeader $fileHeader) {
		list($format, $tracks, $timeDivision) = $fileHeader->getData();

		$text = $this->formatText('format:        ' . $format);
		$text .= $this->formatText('tracks:        ' . $tracks);
		$text .= $this->formatText('time division: ' . $timeDivision);
		return $text;
	}

	/**
	 * @since 1.0
	 * @uses  decreaseIndent()
	 */
	public function afterFileHeader(FileHeader $fileHeader) {
		$this->decreaseIndent();
	}

	/**
	 * @param TrackHeader $trackHeader
	 * @return string
	 * @uses  formatText()
	 * @uses  decreaseIndent()
	 *
	 * @since 1.0
	 * @uses  TrackHeader::getData()
	 */
	public function formatTrackHeader(TrackHeader $trackHeader) {
		list($size) = $trackHeader->getData();

		$text = $this->formatText('---- TRACK ' . $this->currentTrack . ' (' . $size . ' bytes) ----');
		$this->currentTrack++;
		$this->increaseIndent();
		return $text;
	}

	/**
	 * @param Delta $delta
	 *
	 * @return string
	 * @uses  formatText()
	 *
	 * @since 1.0
	 * @uses  Delta::getData()
	 */
	public function formatDelta(Delta $delta) {
		list($ticks) = $delta->getData();
		return $this->formatText('delta: ' . $ticks);
	}

	/**
	 * @param Event $event
	 * @return string
	 * @uses  Event::__toString()
	 *
	 * @since 1.0
	 * @uses  formatText()
	 */
	public function formatEvent(Event $event) {
		return $this->formatText($event->__toString());
	}

	/**
	 * @since 1.0
	 * @uses  decreaseIndent()
	 */
	public function afterTrack() {
		$this->decreaseIndent();
	}

}

?>
