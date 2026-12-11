<?php

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Reporting;

use Tmont\Midi\Parsing\Parser;
use Tmont\Midi\MidiException;
use SplFileObject;

/**
 * Printer that redirects its output to a file
 *
 * @package    Midi
 * @subpackage Reporting
 */
class FilePrinter extends Printer {
	protected ?SplFileObject $file;
	protected int $bytesWritten;

	/**
	 * @uses  FilePrinter::createFileObject()
	 */
	public function __construct(Formatter $formatter, Parser $parser, ?string $file = null) {
		parent::__construct($formatter, $parser);
		$this->file = ($file !== null) ? $this->createFileObject($file, true) : null;
		$this->bytesWritten = 0;
	}

	/**
	 * Opens and returns a file object suitable for writing
	 *
	 * @param string $file Path to the file to open
	 * @param bool $binary Whether to open the file in binary mode
	 */
	public function createFileObject(string $file, bool $binary = false): SplFileObject {
		$mode = 'w' . ($binary ? 'b' : '');
		return new SplFileObject($file, $mode);
	}

	/**
	 * Sets the output file
	 *
	 * @uses  FilePrinter::createFileObject()
	 */
	public function setFile(string|SplFileObject $file): void {
		if (!($file instanceof SplFileObject)) {
			$file = $this->createFileObject($file, true);
		}

		$this->file = $file;
	}

	/**
	 * @throws MidiException If the output file is <code>null</code>
	 */
	protected function printData(string $data): void {
		if ($this->file === null) {
			throw new MidiException('Target not set');
		}

		if (!$data) {
			return;
		}

		$this->file->fwrite($data, strlen($data));
		$this->bytesWritten += strlen($data);
	}
}
