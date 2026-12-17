<?php

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Reporting;

use Tmont\Midi\Delta;
use Tmont\Midi\TrackHeader;
use Tmont\Midi\FileHeader;
use Tmont\Midi\Event;
use Tmont\Midi\Parsing\Parser;

/**
 * Default printer for parse results
 *
 * This class handles the output created by a <code>Formatter</code>.
 *
 * @package    Midi
 * @subpackage Reporting
 */
class Printer {
	protected Formatter $formatter;
	protected Parser $parser;
	protected bool $isParsingTrack;
	protected float $parseTime;
	protected float $totalTime;
	protected array $params;
	protected int $currentTrack = -1;
	protected array $stats = [
		'format' => null,
		'numTracks' => 0,
		'numEvents' => 0,
		'trackStats' => [],
		'eventStats' => [],
		'controllerStats' => [],
		'metaStats' => [],
		'fileStats' => [],
	];
	protected int $currentChunkOffset = 0;

	public function __construct(Formatter $formatter, Parser $parser) {
		$this->formatter = $formatter;
		$this->parser = $parser;
		$this->isParsingTrack = false;
		$this->parseTime = 0;
		$this->totalTime = 0;
		$this->params = array();
	}

	/**
	 * Gets whether a track is currently being a parsed
	 */
	public function isParsingTrack(): bool {
		return $this->isParsingTrack;
	}

	/**
	 * Prints the formatted results of a complete parse
	 *
	 * @uses  Printer::printNext()
	 * @uses  Printer::doPostProcessing()
	 */
	public function printAll(): void {
		$file = $this->parser->getFile();

		$this->stats['fileStats'] = [
			'name' => $file?->getBasename() ?: null,
			'size' => $file?->getSize() ?: 0,
			'contents' => $file ? file_get_contents($file->getRealPath()) : null,
		];

		$file?->fseek(0);

		while ($this->printNext()) {}

		$this->doPostProcessing($this->params);
	}

	/**
	 * Sets a custom parameter
	 */
	public function setParameter(string $key, string $value): void {
		$this->params[$key] = $value;
	}

	/**
	 * Handles any post-processing that the formatter requires
	 *
	 * @param array $params Parameters to set on the post processor
	 * @uses  Formatter::getPostProcessor()
	 * @uses  PostProcessor::setParameter()
	 * @uses  PostProcessor::execute()
	 *
	 */
	public function doPostProcessing(array $params = array()): void {
		$processor = $this->formatter->getPostProcessor();

		foreach ($params as $key => $value) {
			$processor->setParameter($key, $value);
		}

		$processor->execute();
	}

	private static function increment(array &$arr, string|int $key): void {
		if (!isset($arr[$key])) {
			$arr[$key] = 0;
		}
		$arr[$key]++;
	}

	/**
	 * Parses, formats and prints the next chunk
	 *
	 * @return bool true if there is more to parse, false if EOF has been reached
	 * @uses  Parser::parse()
	 * @uses  Printer::printEvent()
	 * @uses  Printer::printDelta()
	 * @uses  Printer::printTrackHeader()
	 * @uses  Printer::printFileHeader()
	 * @uses  Printer::printEof()
	 * @uses  Printer::printData()
	 */
	public function printNext(): bool {
		$totalTime = microtime(true);
		$parseTime = $totalTime;
		$chunk = $this->parser->parse();
		$this->parseTime += microtime(true) - $parseTime;
		$notEof = true;

		if ($chunk !== null) {
			if ($chunk instanceof Delta) {
                if (isset($this->stats['trackStats'][$this->currentTrack])) {
                    $this->stats['trackStats'][$this->currentTrack]['ticks'] += $chunk->getData()[0];
                }
				$this->printDelta($chunk);
			} else if ($chunk instanceof Event) {
				$this->stats['numEvents']++;
				self::increment($this->stats['eventStats'], $chunk->getType());

				if ($chunk instanceof Event\ControllerEvent) {
					self::increment($this->stats['controllerStats'], $chunk->getData()[1]);
				} else if ($chunk instanceof Event\MetaEvent) {
					self::increment($this->stats['metaStats'], $chunk->getSubtype());
				}

				if ($chunk instanceof Event\TrackNameEvent && isset($this->stats['trackStats'][$this->currentTrack])) {
					$this->stats['trackStats'][$this->currentTrack]['name'] = $chunk->getParamDescription();
				}

				$this->printEvent($chunk);
			} else if ($chunk instanceof TrackHeader) {
				$this->currentTrack++;
				$this->stats['numTracks']++;
				$this->stats['trackStats'][$this->currentTrack] = [
					'name' => '',
					'ticks' => 0,
					'offset' => $this->currentChunkOffset,
                ];
				$this->printTrackHeader($chunk);
			} else if ($chunk instanceof FileHeader) {
				$this->stats['format'] = $chunk->getMidiFormat();
				$this->printFileHeader($chunk);
			}
		} else {
			$this->printEof();
			$notEof = false;
		}

		$this->totalTime += microtime(true) - $totalTime;
		$this->currentChunkOffset += ($chunk ? $chunk->getLength() : 0);

		return $notEof;
	}

	protected function printData(string $data): void {
		echo $data;
	}

	/**
	 * @uses  Formatter::beforeEvent()
	 * @uses  Formatter::beforeChunk()
	 * @uses  Formatter::formatEvent()
	 * @uses  Formatter::afterChunk()
	 * @uses  Formatter::afterEvent()
	 * @uses  Printer::printData()
	 *
	 */
	protected function printEvent(Event $event): void {
		$this->printData($this->formatter->beforeEvent($event, $this->stats));
		$this->printData($this->formatter->beforeChunk($event, $this->stats));
		$this->printData($this->formatter->formatEvent($event, $this->stats));
		$this->printData($this->formatter->afterChunk($event, $this->stats));
		$this->printData($this->formatter->afterEvent($event, $this->stats));
	}

	/**
	 * @uses  Formatter::beforeDelta()
	 * @uses  Formatter::beforeChunk()
	 * @uses  Formatter::formatDelta()
	 * @uses  Formatter::afterChunk()
	 * @uses  Formatter::afterDelta()
	 * @uses  Printer::printData()
	 */
	protected function printDelta(Delta $delta): void {
		$this->printData($this->formatter->beforeDelta($delta, $this->stats));
		$this->printData($this->formatter->beforeChunk($delta, $this->stats));
		$this->printData($this->formatter->formatDelta($delta, $this->stats));
		$this->printData($this->formatter->afterChunk($delta, $this->stats));
		$this->printData($this->formatter->afterDelta($delta, $this->stats));
	}

	/**
	 * @uses  Printer::isParsingTrack()
	 * @uses  Formatter::afterTrack()
	 * @uses  Formatter::beforeTrack()
	 * @uses  Formatter::beforeChunk()
	 * @uses  Formatter::beforeTrackHeader()
	 * @uses  Formatter::afterChunk()
	 * @uses  Formatter::afterTrackHeader()
	 * @uses  TrackHeader::getSize()
	 * @uses  Printer::printData()
	 */
	protected function printTrackHeader(TrackHeader $trackHeader): void {
		if ($this->isParsingTrack()) {
			$this->printData($this->formatter->afterTrack($this->stats));
		}

		$this->isParsingTrack = false;

		$this->printData($this->formatter->beforeTrack($this->stats));
		$this->printData($this->formatter->beforeTrackHeader($trackHeader, $this->stats));
		$this->printData($this->formatter->beforeChunk($trackHeader, $this->stats));
		$this->printData($this->formatter->formatTrackHeader($trackHeader, $this->stats));
		$this->printData($this->formatter->afterChunk($trackHeader, $this->stats));
		$this->printData($this->formatter->afterTrackHeader($trackHeader, $this->stats));

		if ($trackHeader->getSize() > 0) {
			$this->isParsingTrack = true;
		}
	}

	/**
	 * @uses  Formatter::beforeFile()
	 * @uses  Formatter::beforeFileHeader()
	 * @uses  Formatter::beforeChunk()
	 * @uses  Formatter::formatFileHeader()
	 * @uses  Formatter::afterChunk()
	 * @uses  Formatter::afterFileHeader()
	 * @uses  Printer::printData()
	 */
	protected function printFileHeader(FileHeader $fileHeader): void {
		$this->printData($this->formatter->beforeFile($this->stats));
		$this->printData($this->formatter->beforeFileHeader($fileHeader, $this->stats));
		$this->printData($this->formatter->beforeChunk($fileHeader, $this->stats));
		$this->printData($this->formatter->formatFileHeader($fileHeader, $this->stats));
		$this->printData($this->formatter->afterChunk($fileHeader, $this->stats));
		$this->printData($this->formatter->afterFileHeader($fileHeader, $this->stats));
	}

	/**
	 * @uses  Printer::isParsingTrack()
	 * @uses  Formatter::afterTrack()
	 * @uses  Formatter::afterFile()
	 * @uses  Printer::printData()
	 */
	protected function printEof(): void {
		if ($this->isParsingTrack()) {
			$this->printData($this->formatter->afterTrack($this->stats));
		}

		$this->printData($this->formatter->afterFile($this->parseTime, $this->totalTime, $this->stats));
		$this->isParsingTrack = false;
	}
}
