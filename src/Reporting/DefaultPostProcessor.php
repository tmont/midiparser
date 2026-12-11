<?php

/**
 * @package    Midi
 * @subpackage Reporting
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Reporting;

/**
 * Empty post processor
 *
 * @package    Midi
 * @subpackage Reporting
 */
class DefaultPostProcessor implements PostProcessor {
	public function __construct() {}
	public function setParameter(string $key, string $value): void {}
	public function execute(): void {}
}
