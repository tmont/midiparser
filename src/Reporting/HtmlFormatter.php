<?php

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
use Tmont\Midi\Event\ChannelEvent;
use Tmont\Midi\Event\MetaEvent;
use Tmont\Midi\Util\Util;

/**
 * Formats parse results in HTML
 *
 * @package    Midi
 * @subpackage Reporting
 */
class HtmlFormatter extends Formatter {
	const string VERSION = '1.1.0';

	/**
	 * The number of the current track
	 */
	protected int $currentTrack = 0;
	protected int $offset = 0;
	private bool $multiFile;
	private ?Delta $delta;

	public function __construct() {
		parent::__construct();
		$this->currentTrack = 0;
		$this->offset = 0;
		$this->multiFile = false;
		$this->delta = null;
	}

	/**
	 * Sets whether this formatter is for multiple HTML files
	 * or a single HTML file
	 */
	public function setMultiFile(bool $multiFile): void {
		$this->multiFile = $multiFile;
	}

	/**
	 * Formats the file pointer offset
	 */
	public function formatOffset(int $offset): string {
		$offset = '0x' . strtoupper(str_pad(dechex($offset), 8, '0', STR_PAD_LEFT));
		return "<td><tt>$offset</tt></td>";
	}

	public function beforeFile(): string {
		$page = ($this->multiFile) ? '<div id="page"> </div>' : '';
		$title = ($this->multiFile) ? 'page' : 'track';

		return <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
	<head>
		<title>MIDI Parse Results</title>
		<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
		<link type="text/css" href="./midiparser.css" rel="stylesheet"/>
		<script type="text/javascript" src="./midiparser.js"></script>
	</head>

	<body>
		$page
		<div id="wrapper">
			<div id="nav">
				<div class="nav" id="nav-previous" title="previous $title"></div>
				<div class="nav" id="nav-next" title="next $title"></div>
			</div>
			<div id="content">
				<table id="parse-results">

HTML;
	}

	/**
	 * @param Chunk $chunk
	 * @return string
	 * @uses  HtmlFormatter::formatOffset()
	 * @uses  Util::binaryToHex()
	 * @uses  Chunk::toBinary()
	 * @uses  Chunk::getLength()
	 * @uses  HtmlFormatter::getChunkClass()
	 */
	public function beforeChunk(Chunk $chunk): string {
		$text = '';

		if ($chunk instanceof Delta) {
			$this->delta = $chunk;
		} else if (!($chunk instanceof Event)) {
			$class = $this->getChunkClass($chunk);
			$text = "<tr class=\"$class\">" . $this->formatOffset($this->offset);
			$text .= '<td><tt>' . wordwrap(implode(' ', Util::binaryToHex($chunk->toBinary())), 23, '<br />') . '</tt></td>';
			$this->offset += $chunk->getLength();
		}

		return $text;
	}

	/**
	 * Gets the CSS class for the chunk type
	 */
	private function getChunkClass(Chunk $chunk): string {
		if ($chunk instanceof ChannelEvent) {
			return 'channel';
		} else if ($chunk instanceof MetaEvent) {
			return 'meta';
		} else {
			return 'header';
		}
	}

	public function afterChunk(Chunk $chunk): string {
		return $chunk instanceof Delta ? '' : '</tr>';
	}

	public function beforeFileHeader(FileHeader $fileHeader): string {
		return "\t\t\t\t\t<tbody>\n";
	}

	/**
	 * @uses  FileHeader::getData()
	 */
	public function formatFileHeader(FileHeader $fileHeader): string {
		list($format, $tracks, $timeDivision) = $fileHeader->getData();
		$text = '<td><a name="file-header"></a>';
		$text .= "MIDI file format: $format, # of tracks: $tracks, Time division: $timeDivision";
		$text .= '</td>';
		return $text;
	}

	public function afterFileHeader(FileHeader $fileHeader): string {
		return "\t\t\t\t\t</tbody>\n";
	}

	public function beforeTrack(): string {
		$this->currentTrack++;
		$track = 'track' . $this->currentTrack;
		return <<<HTML
					<tbody>
						<tr class="trackheader">
							<td colspan="3">
								<a class="track" id="$track" name="$track"></a>
								Track $this->currentTrack
							</td>
						</tr>
					</tbody>
					<tbody>

HTML;
	}

	/**
	 * @uses  TrackHeader::getData()
	 */
	public function formatTrackHeader(TrackHeader $trackHeader): string {
		list($size) = $trackHeader->getData();
		return "<td>Track size: $size bytes</td>";
	}

	/**
	 * @uses  HtmlFormatter::getChunkClass()
	 * @uses  HtmlFormatter::formatOffset()
	 * @uses  Delta::toBinary()
	 * @uses  Util::binaryToHex()
	 * @uses  Event::toBinary()
	 * @uses  Event::getLength()
	 * @uses  Delta::getLength()
	 */
	public function beforeEvent(Event $event): string {
		if ($this->delta === null) {
			return '';
		}

		$class = $this->getChunkClass($event);
		$text = "<tr class=\"$class\">" . $this->formatOffset($this->offset);

		// -- all of this goofy looking math just formats everything prettily -- //
		$deltaHex = Util::binaryToHex($this->delta->toBinary());
		$delta = '<span class="delta">' . wordwrap(implode(' ', $deltaHex), 23, '<br />') . '</span>';

		$eventHex = Util::binaryToHex($event->toBinary());

		$lineLength = 23 - (strlen(implode(' ', $deltaHex)) % 23);

		$eventSegment = wordwrap(implode(' ', $eventHex), $lineLength, '|');
		$bar = strpos($eventSegment, '|');
		if ($bar !== false) {
			$eventSegment = substr($eventSegment, 0, $bar) . '<br />' . wordwrap(substr($eventSegment, $bar + 1), 23, '<br />');
		}
		// -- end goofiness -- //

		$text .= '<td><tt>' . $delta . ' ' . $eventSegment . '</tt></td>';
		$this->offset += $event->getLength() + $this->delta->getLength();
		return $text;
	}

	/**
	 * @uses  Event::__toString()
	 * @uses  Delta::getData()
	 */
	public function formatEvent(Event $event): string {
		if ($this->delta === null) {
			return '';
		}

		list($ticks) = $this->delta->getData();
		return '<td><span class="delta">[' . $ticks . ' ticks]</span> ' . $event . '</td>';
	}

	public function afterTrack(): string {
		return "\t\t\t\t\t</tbody>\n";
	}

	public function afterFile(float $parseTime, float $totalTime): string {
		if ($this->multiFile) {
			//irrelevant for multi file mode, since each file is truncated to a certain length
			$parseTime = '';
		} else {
			$parseTime = ' in ' . round($parseTime, 3) . ' seconds';
		}

		$date = date('M j, Y g:i:s A');
		$name = 'PHP MIDI Parser ' . self::VERSION;
		$author = 'Tommy Montgomery';

		return <<<HTML
				</table>
			</div>

			<div id="footer">
				<p>
					Generated by <a title="$name" href="https://phpmidiparser.com/">$name</a>$parseTime on $date
					<br />
					&copy; 2009 <a title="by $author" href="https://tmont.com/">$author</a>
				</p>
			</div>
		</div>
	</body>
</html>
HTML;
	}

	public function getPostProcessor(): PostProcessor {
		return new HtmlPostProcessor();
	}
}
