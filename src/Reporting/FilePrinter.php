<?php

/**
 * \Tmont\Midi\Reporting\FilePrinter
 *
 * @package    Midi
 * @subpackage Reporting
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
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
 * @since      1.0
 */
class FilePrinter extends Printer {

	/**
	 * @var SplFileObject
	 */
	protected $file;

	/**
	 * @var int
	 */
	protected $bytesWritten;

	/**
	 * @param Formatter $formatter
	 * @param Parser $parser
	 * @param string $file
	 * @since 1.0
	 *
	 */
	public function __construct(Formatter $formatter, Parser $parser, $file = null) {
		parent::__construct($formatter, $parser);
		$this->file = ($file !== null) ? $this->createFileObject($file, true) : null;
		$this->bytesWritten = 0;
	}

	/**
	 * Opens and returns a file object suitable for writing
	 *
	 * @param string $file Path to the file to open
	 * @param bool $binary Whether to open the file in binary mode
	 * @return SplFileObject
	 * @since 1.0
	 *
	 */
	public function createFileObject($file, $binary = false) {
		$mode = 'w' . ($binary ? 'b' : '');
		return new SplFileObject($file, $mode);
	}

	/**
	 * Sets the output file
	 *
	 * @param string|SplFileObject $file
	 * @uses  createFileObject()
	 *
	 * @since 1.1
	 */
	public function setFile($file) {
		if (!($file instanceof SplFileObject)) {
			$file = $this->createFileObject($file, true);
		}

		$this->file = $file;
	}

	/**
	 * @param string $data
	 * @since 1.0
	 *
	 */
	protected function printData($data) {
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

?>
