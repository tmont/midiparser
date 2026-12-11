<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

/**
 * Interface for classes that have parameters (e.g. a ChannelEvent)
 *
 * @package    Midi
 * @subpackage Event
 */
interface Parameterized {
	/**
	 * Gets the description of the parameter(s)
	 */
	public function getParamDescription(): string;
}
