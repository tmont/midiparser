<?php

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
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
 */
class TextFormatter extends Formatter {
	/**
	 * The indentation string
	 */
	protected string $indent;

	/**
	 * The number of the current track
	 */
	protected int $currentTrack;

	public function __construct() {
		parent::__construct();
		$this->indent = '';
		$this->currentTrack = 1;
	}

	/**
	 * Centralized place to output text
	 */
	protected function formatText(string $text): string {
		return $this->indent . $text . "\n";
	}

	protected function increaseIndent(): void {
		$this->indent .= '  ';
	}

	protected function decreaseIndent(): void {
		$this->indent = substr($this->indent, 0, -2);
	}

	/**
	 * @uses  TextFormatter::formatText()
	 * @uses  TextFormatter::increaseIndent()
	 */
	public function beforeFile(array $stats): string {
		$text = $this->formatText('---- FILE START ----');
		$this->increaseIndent();
		return $text;
	}

	/**
	 * @uses  TextFormatter::formatText()
	 * @uses  TextFormatter::increaseIndent()
	 */
	public function beforeFileHeader(FileHeader $fileHeader, array $stats): string {
		$text = $this->formatText('---- FILE HEADER ----');
		$this->increaseIndent();
		return $text;
	}

	/**
	 * @uses  TextFormatter::formatText()
	 * @uses  FileHeader::getData()
	 */
	public function formatFileHeader(FileHeader $fileHeader, array $stats): string {
		list($format, $tracks, $timeDivision) = $fileHeader->getData();

		$text = $this->formatText('format:        ' . $format);
		$text .= $this->formatText('tracks:        ' . $tracks);
		$text .= $this->formatText('time division: ' . $timeDivision);
		return $text;
	}

	/**
	 * @uses  TextFormatter::decreaseIndent()
	 */
	public function afterFileHeader(FileHeader $fileHeader, array $stats): string {
		$this->decreaseIndent();
		return '';
	}

	/**
	 * @uses  TextFormatter::formatText()
	 * @uses  TextFormatter::decreaseIndent()
	 * @uses  TrackHeader::getData()
	 */
	public function formatTrackHeader(TrackHeader $trackHeader, array $stats): string {
		list($size) = $trackHeader->getData();

		$text = $this->formatText('---- TRACK ' . $this->currentTrack . ' (' . $size . ' bytes) ----');
		$this->currentTrack++;
		$this->increaseIndent();
		return $text;
	}

	/**
	 * @uses  TextFormatter::formatText()
	 * @uses  Delta::getData()
	 */
	public function formatDelta(Delta $delta, array $stats): string {
		list($ticks) = $delta->getData();
		return $this->formatText('delta: ' . $ticks);
	}

	/**
	 * @uses  Event::__toString()
	 * @uses  TextFormatter::formatText()
	 */
	public function formatEvent(Event $event, array $stats): string {
		return $this->formatText($event->__toString());
	}

	/**
	 * @uses  TextFormatter::decreaseIndent()
	 */
	public function afterTrack(array $stats): string {
		$this->decreaseIndent();
		return '';
	}
}
