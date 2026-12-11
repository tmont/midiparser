<?php

/**
 * @package    Midi
 * @subpackage Parsing
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Parsing;

use Tmont\Midi\MidiException;

/**
 * Exception for when a parser encounters an unexpected
 * parse state
 *
 * @package    Midi
 * @subpackage Parsing
 */
class StateException extends MidiException {}
