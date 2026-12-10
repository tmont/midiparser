<?php

namespace Tmont\Midi\Tests\Emit;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Delta;
use Tmont\Midi\Emit\Track;
use Tmont\Midi\Event;
use Tmont\Midi\TrackHeader;

class TrackTest extends TestCase {
	private ?Track $obj;

	public function setUp(): void {
		$this->obj = new Track();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetData() {
		$delta = $this->createPartialMock(Delta::class, array('getLength', 'toBinary'));
		$delta->expects($this->once())
			->method('getLength')
			->willReturn(1);
		$delta->expects($this->once())
			->method('toBinary')
			->willReturn('delta|');

		$event = $this->createPartialMock(Event::class, array('getLength', 'toBinary', '__toString', 'getData', 'getType'));
		$event->expects($this->once())
			->method('getLength')
			->willReturn(4);
		$event->expects($this->once())
			->method('toBinary')
			->willReturn('event');

		$trackHeader = $this->createPartialMock(TrackHeader::class, array('toBinary'));
		$trackHeader->expects($this->once())
			->method('toBinary')
			->willReturn('track header|');


		$this->obj = $this->getMockBuilder(Track::class)
			->onlyMethods(array('createTrackHeader'))
			->getMock();
		$this->obj->expects($this->once())
			->method('createTrackHeader')
			->with(5)
			->willReturn($trackHeader);

		$this->obj->appendEvent($event, $delta);

		$this->assertEquals('track header|delta|event', $this->obj->getData());
	}

	public function testAppendEventWithoutDelta() {
		$event = $this->createStub(Event::class);
		$this->assertInstanceOf(Track::class, $this->obj->appendEvent($event));
	}

	public function testCreateTrackHeader() {
		$header = $this->obj->createTrackHeader(2);
		$this->assertInstanceOf(TrackHeader::class, $header);
		$this->assertEquals(2, $header->getSize());
	}
}
