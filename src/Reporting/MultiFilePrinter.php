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
 * Printer that outputs to multiple files
 *
 * @package    Midi
 * @subpackage Reporting
 */
class MultiFilePrinter extends FilePrinter {

	/**
	 * @param ?string $directory The directory to write the report to
	 */
	public function __construct(Formatter $formatter, Parser $parser, ?string $directory = null) {
		parent::__construct($formatter, $parser);
		$this->params['target'] = $directory;
		$this->params['items'] = 1;
		$this->params['multi_file'] = true;
		$this->params['max_file_size'] = 1024 * 50;
	}

	/**
	 * @return bool true if there is more to parse, false if EOF has been reached
	 * @uses  MultiFilePrinter::createIndex()
	 * @uses  MultiFilePrinter::createFileObject()
	 * @uses  Printer::printNext()
	 *
	 */
	public function printNext(): bool {
		if ($this->file === null) {
			$this->createIndex();
			$this->file = $this->createFileObject($this->params['target'] . DIRECTORY_SEPARATOR . 'data' . $this->params['items'] . '.html');
		} else if ($this->bytesWritten >= $this->params['max_file_size']) {
			$this->parseTime = 0;
			$this->totalTime = 0;
			$this->bytesWritten = 0;

			$this->params['items']++;
			$this->file = $this->createFileObject($this->params['target'] . DIRECTORY_SEPARATOR . 'data' . $this->params['items'] . '.html');
		}

		return parent::printNext();
	}

	/**
	 * Creates the index page
	 *
	 * @uses  MultiFilePrinter::createFileObject()
	 * @uses  MultiFilePrinter::printData()
	 * @uses  Formatter::beforeFile()
	 * @uses  Formatter::afterFile()
	 */
	protected function createIndex(): void {
		$this->file = $this->createFileObject($this->params['target'] . DIRECTORY_SEPARATOR . 'index.html');
		$this->printData($this->formatter->beforeFile());
		$this->printData($this->formatter->afterFile(0, 0));
	}

	/**
	 * @uses  Formatter::beforeFileHeader()
	 * @uses  Formatter::beforeChunk()
	 * @uses  Formatter::formatFileHeader()
	 * @uses  Formatter::afterChunk()
	 * @uses  Formatter::afterFileHeader()
	 * @uses  MultiFilePrinter::printData()
	 */
	protected function printFileHeader(FileHeader $fileHeader): void {
		$this->printData($this->formatter->beforeFileHeader($fileHeader));
		$this->printData($this->formatter->beforeChunk($fileHeader));
		$this->printData($this->formatter->formatFileHeader($fileHeader));
		$this->printData($this->formatter->afterChunk($fileHeader));
		$this->printData($this->formatter->afterFileHeader($fileHeader));
	}

	protected function printEof(): void {
		$this->isParsingTrack = false;
	}
}
