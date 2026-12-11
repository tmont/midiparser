<?php

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Reporting;

/**
 * Handles post-processing for printers after parsing, formatting
 * and printing is complete
 *
 * @package    Midi
 * @subpackage Reporting
 */
interface PostProcessor {
	/**
	 * Sets a custom parameter for the post processor
	 */
	public function setParameter(string $key, string $value): void;

	/**
	 * Performs the post -rocessing instructions
	 */
	public function execute(): void;
}
