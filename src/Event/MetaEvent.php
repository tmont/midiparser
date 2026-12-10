<?php

/**
 * \Tmont\Midi\Event\MetaEvent
 *
 * @package    Midi
 * @subpackage Event
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Event;

use Tmont\Midi\Event;
use Tmont\Midi\Util\Util;

/**
 * Base class for all meta events
 *
 * @package    Midi
 * @subpackage Event
 * @since      1.0
 * @todo       Still missing meta events 0xF1-0xFE
 */
abstract class MetaEvent implements Parameterized, Event {

	/**
	 * The length in bytes of the data
	 *
	 * @var mixed
	 */
	protected $length;

	/**
	 * The content of the meta event
	 *
	 * @var string|array
	 */
	protected $data;

	/**
	 * Constructor
	 *
	 * @param string|array $data
	 * @since 1.0
	 *
	 */
	public function __construct($data = null) {
		if (is_string($data)) {
			$this->length = strlen($data);
		} else if (is_array($data)) {
			$this->length = count($data);
		} else {
			$this->length = 0;
		}

		$this->data = $data;
	}

	/**
	 * Gets the length of this meta event in bytes
	 *
	 * @return int
	 * @uses  Util::getDeltaByteSequence()
	 *
	 * @since 1.0
	 */
	public function getLength() {
		$lengthOfDelta = strlen(Util::getDeltaByteSequence($this->length));

		//meta event (0xFF), meta event type, length of data, data
		return 1 + 1 + $lengthOfDelta + $this->length;
	}

	/**
	 * Gets the string representation of this meta event
	 *
	 * @return string
	 * @uses  EventType::getEventName()
	 * @uses  MetaEventType::getEventTypeName()
	 * @uses  getParamDescription()
	 * @uses  getType()
	 * @uses  getSubtype()
	 *
	 * @since 1.0
	 */
	public function __toString() {
		return MetaEventType::getEventTypeName($this->getSubtype()) . ': ' . $this->getParamDescription();
	}

	/**
	 * Gets the binary representation of this meta event
	 *
	 * @return binary
	 * @uses  Util::pack()
	 * @uses  Util::getDeltaByteSequence()
	 * @uses  getSubtype()
	 *
	 * @since 1.0
	 */
	public function toBinary() {
		if (is_array($this->data)) {
			$data = '';
			foreach ($this->data as $datum) {
				$data .= Util::pack($datum);
			}
		} else {
			$data = $this->data;
		}

		return
			Util::pack($this->getType(), $this->getSubtype()) .
			Util::getDeltaByteSequence($this->length) .
			$data;
	}

	/**
	 * Gets the data associated with this meta event
	 *
	 * @return array [0] => meta subtype, [1] => length, [2] => data
	 * @uses  getSubtype()
	 *
	 * @since 1.0
	 */
	public function getData() {
		return array(
			$this->getSubtype(),
			$this->length,
			$this->data
		);
	}

	/**
	 * Gets the event type
	 *
	 * @return int
	 * @uses  EventType::META
	 *
	 * @since 1.0
	 */
	public function getType() {
		return EventType::META;
	}

	/**
	 * Gets the meta event subtype for this event
	 *
	 * @return int
	 * @since 1.0
	 *
	 */
	public abstract function getSubtype();

}

?>
