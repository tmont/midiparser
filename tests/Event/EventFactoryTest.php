<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\EventFactory;
use Tmont\Midi\Event\EventType;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event as Event;
use Tmont\Midi\MidiException;

class EventFactoryTest extends TestCase {
	private ?EventFactory $obj;

	public function setUp(): void {
		$this->obj = new EventFactory();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testCreateChannelEvent() {
		$this->assertInstanceOf(Event\NoteOffEvent::class, $this->obj->createChannelEvent(EventType::NOTE_OFF, 1, 1, 1));
		$this->assertInstanceOf(Event\NoteOnEvent::class, $this->obj->createChannelEvent(EventType::NOTE_ON, 1, 1, 1));
		$this->assertInstanceOf(Event\NoteAftertouchEvent::class, $this->obj->createChannelEvent(EventType::NOTE_AFTERTOUCH, 1, 1, 1));
		$this->assertInstanceOf(Event\ControllerEvent::class, $this->obj->createChannelEvent(EventType::CONTROLLER, 1, 1, 1));
		$this->assertInstanceOf(Event\ProgramChangeEvent::class, $this->obj->createChannelEvent(EventType::PROGRAM_CHANGE, 1, 1, 1));
		$this->assertInstanceOf(Event\ChannelAftertouchEvent::class, $this->obj->createChannelEvent(EventType::CHANNEL_AFTERTOUCH, 1, 1, 1));
		$this->assertInstanceOf(Event\PitchBendEvent::class, $this->obj->createChannelEvent(EventType::PITCH_BEND, 1, 1, 1));
	}

	public function testCreateChannelEventWithInvalidEventType() {
		$this->expectException(MidiException::class);
		$this->expectExceptionMessageIs('Invalid channel event');
		$this->obj->createChannelEvent(-1, 1, 1, 1);
	}

	public function testCreateMetaEvent() {
		$this->assertInstanceOf(Event\SequenceNumberEvent::class, $this->obj->createMetaEvent(MetaEventType::SEQUENCE_NUMBER, pack('C2', 0, 1)));
		$this->assertInstanceOf(Event\TextEvent::class, $this->obj->createMetaEvent(MetaEventType::TEXT_EVENT, 'foo'));
		$this->assertInstanceOf(Event\CopyrightNoticeEvent::class, $this->obj->createMetaEvent(MetaEventType::COPYRIGHT_NOTICE, 'foo'));
		$this->assertInstanceOf(Event\TrackNameEvent::class, $this->obj->createMetaEvent(MetaEventType::TRACK_NAME, 'foo'));
		$this->assertInstanceOf(Event\InstrumentNameEvent::class, $this->obj->createMetaEvent(MetaEventType::INSTRUMENT_NAME, 'foo'));
		$this->assertInstanceOf(Event\LyricsEvent::class, $this->obj->createMetaEvent(MetaEventType::LYRICS, 'foo'));
		$this->assertInstanceOf(Event\MarkerEvent::class, $this->obj->createMetaEvent(MetaEventType::MARKER, 'foo'));
		$this->assertInstanceOf(Event\CuePointEvent::class, $this->obj->createMetaEvent(MetaEventType::CUE_POINT, 'foo'));
		$this->assertInstanceOf(Event\EndOfTrackEvent::class, $this->obj->createMetaEvent(MetaEventType::END_OF_TRACK, null));
		$this->assertInstanceOf(Event\ChannelPrefixEvent::class, $this->obj->createMetaEvent(MetaEventType::CHANNEL_PREFIX, pack('C', 0)));
		$this->assertInstanceOf(Event\SetTempoEvent::class, $this->obj->createMetaEvent(MetaEventType::SET_TEMPO, pack('C3', 0, 0, 1)));
		$this->assertInstanceOf(Event\SmpteOffsetEvent::class, $this->obj->createMetaEvent(MetaEventType::SMPTE_OFFSET, pack('C5', 1, 2, 3, 4, 5)));
		$this->assertInstanceOf(Event\TimeSignatureEvent::class, $this->obj->createMetaEvent(MetaEventType::TIME_SIGNATURE, pack('C4', 1, 2, 3, 4)));
		$this->assertInstanceOf(Event\KeySignatureEvent::class, $this->obj->createMetaEvent(MetaEventType::KEY_SIGNATURE, pack('C2', 1, 2)));
		$this->assertInstanceOf(Event\SequencerSpecificEvent::class, $this->obj->createMetaEvent(MetaEventType::SEQUENCER_SPECIFIC, 'foo'));
	}

	public function testCreateSystemExclusiveEvent() {
		$this->assertInstanceOf(Event\SystemExclusiveEvent::class, $this->obj->createSystemExclusiveEvent(array('f')));
	}

	public function testCreateMetaEventWithInvalidEventType() {
		$this->assertInstanceOf(Event\UnknownMetaEvent::class, $this->obj->createMetaEvent(MetaEventType::DEVICE_NAME, 1));
	}
}
