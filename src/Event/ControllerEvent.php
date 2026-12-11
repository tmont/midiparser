<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Controller;

/**
 * Represents controller updates for a particular channel
 *
 * @package    Midi
 * @subpackage Event
 * @see        Controller
 */
class ControllerEvent extends ChannelEvent {

	/**
	 * Gets a description of each controller type
	 *
	 * @todo  Implement each controller type
	 */
	public function getControllerDetail(): string {
		switch ($this->param1) {
			default:
				return 'value [' . $this->param2 . ']';
		}
	}

	/**
	 * @uses  Controller::getControllerName()
	 * @uses  ControllerEvent::getControllerDetail()
	 */
	public function getParamDescription(): string {
		return Controller::getControllerName($this->param1) . ' ' . $this->getControllerDetail();
	}

	/**
	 * @uses  EventType::CONTROLLER
	 */
	public function getType(): int {
		return EventType::CONTROLLER;
	}
}
