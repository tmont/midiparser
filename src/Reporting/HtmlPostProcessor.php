<?php

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Reporting;

use SplFileObject;

/**
 * Handles post-processing for HTML formatters
 *
 * @package    Midi
 * @subpackage Reporting
 */
class HtmlPostProcessor implements PostProcessor {
	private array $params;

	public function __construct() {
		$this->params = array(
			'target' => null,
			'items' => 0,
			'multi_file' => false
		);
	}

	/**
	 * @param string $key Valid values are "target", "items", "max_file_size", or "multi_file"
	 */
	public function setParameter(string $key, string $value): void {
		if (array_key_exists($key, $this->params)) {
			$this->params[$key] = $value;
		}
	}

	/**
	 * Opens and returns a file object suitable for writing
	 *
	 * @param string $file Path to the file to open
	 */
	public function createFileObject(string $file): SplFileObject {
		return new SplFileObject($file, 'w');
	}

	/**
	 * @uses  HtmlPostProcessor::createFileObject()
	 * @uses  HtmlPostProcessor::copyFile()
	 */
	public function execute(): void {
		$target = $this->params['target'] ?? '';
		$numItems = $this->params['items'] ?? '';
		$isMultiFile = (bool)($this->params['multi_file'] ?? false);

		$dir = dirname(__FILE__) . '/_html';

		$javascript = $dir . ($isMultiFile ? '/midiparser-multi.js' : '/midiparser.js');
		$data = preg_replace('/\{numItems\}/', $numItems, file_get_contents($javascript));

		$this->createFileObject($target . '/midiparser.js')->fwrite($data, strlen($data));
		unset($data);

		$files = array(
			'/midiparser.css',
			'/row.png',
			'/arrow_left.png',
			'/arrow_right.png',
			'/loading.gif'
		);

		foreach ($files as $file) {
			$this->copyFile($dir . $file, $target . $file);
		}
	}

	//@codeCoverageIgnoreStart
	/**
	 * Copies a file
	 *
	 * @ignore
	 */
	protected function copyFile(string $source, string $target) {
		copy($source, $target);
	}
	//@codeCoverageIgnoreEnd
}
