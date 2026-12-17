<?php

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Reporting;

use Tmont\Midi\Chunk;
use Tmont\Midi\Delta;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\FileHeader;
use Tmont\Midi\TrackHeader;
use Tmont\Midi\Event;
use Tmont\Midi\Event\ChannelEvent;
use Tmont\Midi\Event\MetaEvent;
use Tmont\Midi\Util\Controller;
use Tmont\Midi\Util\Util;

/**
 * Formats parse results in HTML
 *
 * @package    Midi
 * @subpackage Reporting
 */
class HtmlFormatter extends Formatter {
	const string VERSION = '2.0.0';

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

	private static function getEventRows(array &$stats, callable $transformName): string {
		arsort($stats);
		return implode('', array_map(
			fn($count, $name) => '<tr><td>' . htmlentities($transformName($name)) . "</td><td class=\"count number-fmt\">{$count}</td></tr>",
			$stats,
			array_keys($stats),
		));
	}

	private function createNavBar(array $stats): string {
		$numTracks = $stats['numTracks'] ?? 0;
		$trackDisplay = "<span class=\"number-fmt\">{$numTracks}</span>" . ' track' . ($numTracks === 1 ? '' : 's');

		$totalEvents = $stats['numEvents'] ?? 0;
		$eventDisplay = "<span class=\"number-fmt\">{$totalEvents}</span>" . ' event' . ($totalEvents === 1 ? '' : 's');

		$stats['eventStats'] = $stats['eventStats'] ?? [];
		$stats['controllerStats'] = $stats['controllerStats'] ?? [];
		$stats['metaStats'] = $stats['metaStats'] ?? [];
		$eventRows = self::getEventRows($stats['eventStats'], fn ($name) => Event\EventType::getEventName($name));
		$controllerRows = self::getEventRows($stats['controllerStats'], fn ($name) => Controller::getControllerName($name));
		$metaRows = self::getEventRows($stats['metaStats'], fn ($name) => MetaEventType::getEventTypeName($name));

		$trackSelector = '<select id="track-selector" autocomplete="off" class="ellipsize">';
		$trackStats = $stats['trackStats'] ?? [];
		foreach ($trackStats as $num => $trackStat) {
			$displayNum = $num + 1;
			$name = htmlentities($trackStat['name'] ?: "Track {$displayNum}");
			$trackSelector .= "<option value=\"{$num}\">{$name}</option>";
		}
		$trackSelector .= '</select>';

		$pagination = '';
		$numPages = $stats['numPages'] ?? 0;

		if ($this->multiFile && $numPages > 1) {
			$pagination = <<<HTML
<div class="pagination-ctrl">
	<button class="link pagination-ctrl-first" disabled title="Go to first page">«</button>
	<button class="link pagination-ctrl-prev" disabled title="Go to previous page">‹</button>
	<ul class="pagination-ctrl-page-list">
		<li>1</li>
	</ul>
	<button class="link pagination-ctrl-next" title="Go to next page">›</button>
	<button class="link pagination-ctrl-last" title="Go to last page">»</button>
</div>
HTML;
		}

		$base64MidiData = base64_encode($stats['fileStats']['contents'] ?? '');
		$filename = $stats['fileStats']['name'] ?? '';
		$filesize = $stats['fileStats']['size'] ?? 0;
		$unit = ' bytes';

		if ($filesize > 1024 * 1024) {
			$filesize /= 1024 * 1024;
			$unit = 'MB';
		} else if ($filesize > 1024) {
			$filesize /= 1024;
			$unit = 'KB';
		}

		$filesize = round($filesize, 1);
		$format = $stats['format'] ?? 0;

		return <<<HTML
<div id="nav">
	<div class="header-info">
		<a href="data:audio/mid;base64,{$base64MidiData}" download="{$filename}" class="download-link">
			<span class="ellipsize">{$filename}</span>
			 ({$filesize}{$unit})
		 </a>
		<span class="vertical-divider">|</span>
		<span>Format {$format}</span>
		<span class="vertical-divider">|</span>
		<div>{$trackDisplay}</div>
		<span class="vertical-divider">|</span>
		<button popovertarget="event-details" class="link event-details-toggler">{$eventDisplay}</button>
		<span class="vertical-divider">|</span>
		<div class="track-selector">{$trackSelector}</div>
	</div>
	<div class="message-center"></div>
	{$pagination}
</div>
<dialog id="event-details" popover>
	<div class="stat-grid">
		<div class="stat-grid-item">
			<header>All events</header>
			<div class="table-wrapper"><table class="stat-table">
				<tbody>{$eventRows}</tbody>
			</table></div>
		</div>
		<div class="stat-grid-item">
			<header>Controller events</header>
			<div class="table-wrapper"><table class="stat-table">
				<tbody>{$controllerRows}</tbody>
			</table></div>
		</div>
		<div class="stat-grid-item">
			<header>Meta events</header>
			<div class="table-wrapper"><table class="stat-table">
				<tbody>{$metaRows}</tbody>
			</table></div>
		</div>
	</div>
</dialog>
HTML;

	}

	public function beforeFile(array $stats): string {
		return <<<HTML
<!DOCTYPE html>

<html lang="en">
	<head>
		<title>MIDI Parse Results</title>
		<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link type="text/css" href="./midiparser.css" rel="stylesheet"/>
	</head>

	<body>
		<div id="bg-tile"></div>
		<div id="wrapper">
			<div id="content">
				<table id="parse-results">

HTML;
	}

	/**
	 * @uses  HtmlFormatter::formatOffset()
	 * @uses  Util::binaryToHex()
	 * @uses  Chunk::toBinary()
	 * @uses  Chunk::getLength()
	 * @uses  HtmlFormatter::getChunkClass()
	 */
	public function beforeChunk(Chunk $chunk, array $stats): string {
		$text = '';

		if ($chunk instanceof Delta) {
			$this->delta = $chunk;
		} else if (!($chunk instanceof Event)) {
			$class = $this->getChunkClass($chunk);
			$text = "<tr class=\"$class\" id=\"offset-{$this->offset}\">" . $this->formatOffset($this->offset);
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

	public function afterChunk(Chunk $chunk, array $stats): string {
		return $chunk instanceof Delta ? '' : '</tr>';
	}

	public function beforeFileHeader(FileHeader $fileHeader, array $stats): string {
		return "\t\t\t\t\t<tbody>\n";
	}

	/**
	 * @uses  FileHeader::getData()
	 */
	public function formatFileHeader(FileHeader $fileHeader, array $stats): string {
		list($format, $tracks, $timeDivision) = $fileHeader->getData();
		$text = '<td><a name="file-header"></a>';
		$text .= "MIDI file format: $format, # of tracks: $tracks, Time division: $timeDivision";
		$text .= '</td>';
		return $text;
	}

	public function afterFileHeader(FileHeader $fileHeader, array $stats): string {
		return "\t\t\t\t\t</tbody>\n";
	}

	public function beforeTrack(array $stats): string {
		$trackId = $this->currentTrack;
		$this->currentTrack++;
		return <<<HTML
					<tbody>
						<tr class="trackheader">
							<td colspan="3">
								<a class="track" id="track-{$trackId}"></a>
								Track {$this->currentTrack}
							</td>
						</tr>
					</tbody>
					<tbody>

HTML;
	}

	/**
	 * @uses  TrackHeader::getData()
	 */
	public function formatTrackHeader(TrackHeader $trackHeader, array $stats): string {
		list($size) = $trackHeader->getData();
		return "<td>Track size: <span class=\"number-fmt\">{$size}</span> bytes</td>";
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
	public function beforeEvent(Event $event, array $stats): string {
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
		$eventSegment = str_replace('|', ' ', $eventSegment);
		// -- end goofiness -- //

		$text .= '<td><tt>' . $delta . ' ' . $eventSegment . '</tt></td>';
		$this->offset += $event->getLength() + $this->delta->getLength();
		return $text;
	}

	/**
	 * @uses  Event::__toString()
	 * @uses  Delta::getData()
	 */
	public function formatEvent(Event $event, array $stats): string {
		if ($this->delta === null) {
			return '';
		}

		list($ticks) = $this->delta->getData();
		return '<td><span class="delta">[' . $ticks . ' ticks]</span> ' . htmlentities((string)$event) . '</td>';
	}

	public function afterTrack(array $stats): string {
		return "\t\t\t\t\t</tbody>\n";
	}

	public function afterFile(float $parseTime, float $totalTime, array $stats): string {
		$elapsedDisplay = ' in ' . round($totalTime, 2) . 's';

		$date = htmlentities(date('c'));
		$name = htmlentities('PHP MIDI Parser ' . self::VERSION);
		$author = htmlentities('Tommy Montgomery');

		$htmlStats = [
			...$stats,
			'isMultiFile' => $this->multiFile,
			'controllerStats' => array_combine(
				array_map(fn($type) => Controller::getControllerName($type), array_keys($stats['controllerStats'] ?? [])),
				array_values($stats['controllerStats'] ?? []),
			),
			'metaStats' => array_combine(
				array_map(fn($type) => MetaEventType::getEventTypeName($type), array_keys($stats['metaStats'] ?? [])),
				array_values($stats['metaStats'] ?? []),
			),
			'eventStats' => array_combine(
				array_map(fn ($type) => Event\EventType::getEventName($type), array_keys($stats['eventStats'] ?? [])),
				array_values($stats['eventStats'] ?? []),
            ),
			'fileStats' => [
				'name' => $stats['fileStats']['name'] ?? '',
				'size' => $stats['fileStats']['size'] ?? 0,
			],
        ];
		$htmlStats = json_encode($htmlStats, JSON_UNESCAPED_SLASHES);

		$nav = $this->createNavBar($stats);

		return <<<HTML
				</table>
			</div>
			
			{$nav}

			<div id="footer">
				<p>
					Generated by <a title="{$name}" href="https://phpmidiparser.com/">{$name}</a>{$elapsedDisplay} on 
					<time datetime="{$date}">{$date}</time>
					<br />
					&copy; 2009&ndash;2026 <a title="by {$author}" href="https://tmont.com/">{$author}</a>
				</p>
			</div>
		</div>
		
		<script>window.midiParserStats = {$htmlStats};</script>
		<script type="text/javascript" src="./midiparser.js"></script>
	</body>
</html>
HTML;
	}

	public function getPostProcessor(): PostProcessor {
		return new HtmlPostProcessor();
	}
}
