<?php

/**
 * @package    Midi
 * @subpackage Parsing
 * @copyright  2009 Tommy Montgomery
 */

namespace Tmont\Midi\Parsing;

use Tmont\Midi\Event;
use Tmont\Midi\Event\ChannelEvent;
use Tmont\Midi\Event\EventFactory;
use Tmont\Midi\MidiException;
use Tmont\Midi\Util\Util;

/**
 * Class for parsing MIDI events
 *
 * @package    Midi
 * @subpackage Parsing
 */
class EventParser extends Parser {
	/**
	 * The current continuation event type
	 */
	protected ?int $continuationEvent = null;
	private EventFactory $eventFactory;

	public function __construct(?EventFactory $eventFactory = null) {
		parent::__construct();

		$this->continuationEvent = null;
		$this->eventFactory = $eventFactory ?: new EventFactory();
	}

	/**
	 * @throws ParseException|MidiException
	 * @uses  Util::unpack()
	 * @uses  EventParser::parseChannelEvent()
	 * @uses  EventParser::parseMetaEvent()
	 * @uses  EventParser::parseSystemExclusiveEvent()
	 * @uses  Parser::read()
	 */
	public function parse(): Event {
		$byte = $this->read(1, true);

		$eventType = Util::unpack($byte);
		$eventType = $eventType[0];
		$isContinuation = false;

		if ($eventType < 0x80) {
			if ($this->continuationEvent === null) {
				throw new ParseException('Invalid event: first byte must be greater than or equal to 0x80');
			}

			$eventType = $this->continuationEvent;
			$isContinuation = true;
			//rewind one byte so that parseChannelEvent() doesn't throw an exception
			//when it can't find two more bytes
			$this->file->fseek(-1, SEEK_CUR);
		} else {
			$this->continuationEvent = $eventType;
		}

		if ($eventType < 0xF0) {
			return $this->parseChannelEvent($eventType, $isContinuation);
		} else if ($eventType === 0xFF) {
			return $this->parseMetaEvent();
		} else if ($eventType === 0xF0) {
			return $this->parseSystemExclusiveEvent();
		}

		throw new ParseException('Unsupported event type: 0x' . strtoupper(dechex($eventType)));
	}

	/**
	 * Parses the buffer stream for a channel event
	 *
	 * @param int $eventType See <code>EventType</code>
	 * @param bool $isContinuation Whether the event is a continuation of a previous event
	 * @throws MidiException
	 * @uses  ChannelEvent::setContinuation()
	 * @uses  EventFactory::createChannelEvent()
	 * @uses  Util::unpack()
	 */
	protected function parseChannelEvent(int $eventType, bool $isContinuation): ChannelEvent {
		$type = $eventType & 0xF0;
		if ($type === 0xC0 || $type === 0xD0) {
			$data = Util::unpack($this->read(1, true));
			$data[1] = null;
		} else {
			$data = Util::unpack($this->read(2, true));
		}

		$event = $this->eventFactory->createChannelEvent($eventType & 0xF0, $eventType & 0x0F, $data[0], $data[1]);
		if ($isContinuation) {
			$event->setContinuation(true);
		}

		return $event;
	}

	/**
	 * Parses the buffer stream for a meta event
	 *
	 * @uses  Parser::read()
	 * @uses  Util::unpack()
	 * @uses  Parser::getDelta()
	 * @uses  EventFactory::createMetaEvent()
	 */
	protected function parseMetaEvent(): Event\MetaEvent {
		$metaEventType = Util::unpack($this->read(1, true));
		$metaEventType = $metaEventType[0];
		$length = $this->getDelta();
		$data = $this->read($length, true);

		return $this->eventFactory->createMetaEvent($metaEventType, $data);
	}

	/**
	 * Parses the buffer stream for a system exclusive event
	 *
	 * @uses  Parser::getDelta()
	 * @uses  Parser::read()
	 * @uses  EventFactory::createSystemExclusiveEvent()
	 */
	protected function parseSystemExclusiveEvent(): Event\SystemExclusiveEvent {
		$length = $this->getDelta();
		$data = $this->read($length, true);
		return $this->eventFactory->createSystemExclusiveEvent(str_split($data));
	}
}
