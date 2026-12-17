<?php

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Delta;
use Tmont\Midi\Event;
use Tmont\Midi\FileHeader;
use Tmont\Midi\Reporting\TextFormatter;
use Tmont\Midi\TrackHeader;

class TextFormatterTest extends TestCase {
	private TextFormatter $obj;

	public function setUp(): void {
		$this->obj = new TextFormatter();
	}

	public function testBeforeFile() {
		$this->assertEquals("---- FILE START ----\n", $this->obj->beforeFile([]));
	}

	public function testBeforeFileHeader() {
		$fileHeader = $this->createStub(FileHeader::class);
		$this->assertEquals("---- FILE HEADER ----\n", $this->obj->beforeFileHeader($fileHeader, []));
	}

	public function testFormatFileHeader() {
		$expected = "format:        1\n";
		$expected .= "tracks:        7\n";
		$expected .= "time division: 240\n";

		$fileHeader = $this->createPartialMock(FileHeader::class, array('getData'));
		$fileHeader->expects($this->once())
			->method('getData')
			->willReturn(array(1, 7, 240));

		$this->assertEquals($expected, $this->obj->formatFileHeader($fileHeader, []));
	}

	public function testAfterFileHeader() {
		$this->obj = $this->createPartialMock(TextFormatter::class, array('decreaseIndent'));
		$this->obj->expects($this->once())
			->method('decreaseIndent');

		$fileHeader = $this->createStub(FileHeader::class);
		$this->obj->afterFileHeader($fileHeader, []);
	}

	public function testFormatTrackHeaderAndAfterTrack() {
		$trackHeader = $this->createPartialMock(TrackHeader::class, array('getData'));
		$trackHeader->expects($this->exactly(2))
			->method('getData')
			->willReturnOnConsecutiveCalls(array(3), array(5));

		$this->assertEquals("---- TRACK 1 (3 bytes) ----\n", $this->obj->formatTrackHeader($trackHeader, []));
		$this->obj->afterTrack([]);
		$this->assertEquals("---- TRACK 2 (5 bytes) ----\n", $this->obj->formatTrackHeader($trackHeader, []));
	}

	public function testFormatDelta() {
		$delta = $this->createPartialMock(Delta::class, array('getData'));
		$delta->expects($this->once())
			->method('getData')
			->willReturn(array(100));

		$this->assertEquals("delta: 100\n", $this->obj->formatDelta($delta, []));
	}

	public function testFormatEvent() {
		$event = $this->createPartialMock(Event::class, array('getData', '__toString', 'toBinary', 'getLength', 'getType'));
		$event->expects($this->once())
			->method('__toString')
			->willReturn('yay!');

		$this->assertEquals("yay!\n", $this->obj->formatEvent($event, []));
	}
}
