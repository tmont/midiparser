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
				$this->printDelta($chunk);
			} else if ($chunk instanceof Event) {
				$this->printEvent($chunk);
			} else if ($chunk instanceof TrackHeader) {
				$this->printTrackHeader($chunk);
			} else if ($chunk instanceof FileHeader) {
				$this->printFileHeader($chunk);
			}
		} else {
			$this->printEof();
			$notEof = false;
		}

		$this->totalTime += microtime(true) - $totalTime;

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
		$this->printData($this->formatter->beforeEvent($event));
		$this->printData($this->formatter->beforeChunk($event));
		$this->printData($this->formatter->formatEvent($event));
		$this->printData($this->formatter->afterChunk($event));
		$this->printData($this->formatter->afterEvent($event));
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
		$this->printData($this->formatter->beforeDelta($delta));
		$this->printData($this->formatter->beforeChunk($delta));
		$this->printData($this->formatter->formatDelta($delta));
		$this->printData($this->formatter->afterChunk($delta));
		$this->printData($this->formatter->afterDelta($delta));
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
			$this->printData($this->formatter->afterTrack());
		}

		$this->isParsingTrack = false;

		$this->printData($this->formatter->beforeTrack());
		$this->printData($this->formatter->beforeTrackHeader($trackHeader));
		$this->printData($this->formatter->beforeChunk($trackHeader));
		$this->printData($this->formatter->formatTrackHeader($trackHeader));
		$this->printData($this->formatter->afterChunk($trackHeader));
		$this->printData($this->formatter->afterTrackHeader($trackHeader));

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
		$this->printData($this->formatter->beforeFile());
		$this->printData($this->formatter->beforeFileHeader($fileHeader));
		$this->printData($this->formatter->beforeChunk($fileHeader));
		$this->printData($this->formatter->formatFileHeader($fileHeader));
		$this->printData($this->formatter->afterChunk($fileHeader));
		$this->printData($this->formatter->afterFileHeader($fileHeader));
	}

	/**
	 * @uses  Printer::isParsingTrack()
	 * @uses  Formatter::afterTrack()
	 * @uses  Formatter::afterFile()
	 * @uses  Printer::printData()
	 */
	protected function printEof(): void {
		if ($this->isParsingTrack()) {
			$this->printData($this->formatter->afterTrack());
		}

		$this->printData($this->formatter->afterFile($this->parseTime, $this->totalTime));
		$this->isParsingTrack = false;
	}
}
