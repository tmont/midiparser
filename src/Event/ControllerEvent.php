<?php

/**
 * Tmont\Midi\Event\ControllerEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Util\Controller;

/**
 * Represents controller updates for a particular channel
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 * @see        Controller
 */
class ControllerEvent extends ChannelEvent {

	/**
	 * Gets a description of each controller type
	 *
	 * @return string
	 * @todo  Implement each controller type
	 *
	 * @since 1.0
	 */
	public function getControllerDetail() {
		switch ($this->param1) {
			default:
				return 'value [' . $this->param2 . ']';
		}
	}

	/**
	 * @return string
	 * @uses  Controller::getControllerName()
	 * @uses  getControllerDetail()
	 *
	 * @since 1.0
	 */
	public function getParamDescription() {
		return Controller::getControllerName($this->param1) . ' ' . $this->getControllerDetail();
	}

	/**
	 * @return int
	 * @uses  EventType::CONTROLLER
	 *
	 * @since 1.0
	 */
	public function getType() {
		return EventType::CONTROLLER;
	}

}

?>
