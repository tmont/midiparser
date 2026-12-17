<?php

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Chunk;
use Tmont\Midi\Delta;
use Tmont\Midi\Event;
use Tmont\Midi\FileHeader;
use Tmont\Midi\Reporting\DefaultPostProcessor;
use Tmont\Midi\Reporting\Formatter;
use Tmont\Midi\TrackHeader;

class FormatterTest extends TestCase {
	private ?Formatter $obj;

	public function setUp(): void {
		$this->obj = new Formatter();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testBeforeFile() {
		$this->assertEmpty($this->obj->beforeFile([]));
	}

	public function testBeforeFileHeader() {
		$fileHeader = $this->createStub(FileHeader::class);
		$this->assertEmpty($this->obj->beforeFileHeader($fileHeader, []));
	}

	public function testFormatFileHeader() {
		$fileHeader = $this->createStub(FileHeader::class);
		$this->assertEmpty($this->obj->formatFileHeader($fileHeader, []));
	}

	public function testAfterFileHeader() {
		$fileHeader = $this->createStub(FileHeader::class);
		$this->assertEmpty($this->obj->afterFileHeader($fileHeader, []));
	}

	public function testBeforeTrack() {
		$this->assertEmpty($this->obj->beforeTrack([]));
	}

	public function testBeforeTrackHeader() {
		$trackHeader = $this->createStub(TrackHeader::class);
		$this->assertEmpty($this->obj->beforeTrackHeader($trackHeader, []));
	}

	public function testFormatTrackHeader() {
		$trackHeader = $this->createStub(TrackHeader::class);
		$this->assertEmpty($this->obj->formatTrackHeader($trackHeader, []));
	}

	public function testAfterTrackHeader() {
		$trackHeader = $this->createStub(TrackHeader::class);
		$this->assertEmpty($this->obj->afterTrackHeader($trackHeader, []));
	}

	public function testBeforeDelta() {
		$delta = $this->createStub(Delta::class);
		$this->assertEmpty($this->obj->beforeDelta($delta, []));
	}

	public function testFormatDelta() {
		$delta = $this->createStub(Delta::class);
		$this->assertEmpty($this->obj->formatDelta($delta, []));
	}

	public function testAfterDelta() {
		$delta = $this->createStub(Delta::class);
		$this->assertEmpty($this->obj->afterDelta($delta, []));
	}

	public function testBeforeEvent() {
		$event = $this->createStub(Event::class);
		$this->assertEmpty($this->obj->beforeEvent($event, []));
	}

	public function testFormatEvent() {
		$event = $this->createStub(Event::class);
		$this->assertEmpty($this->obj->formatEvent($event, []));
	}

	public function testAfterEvent() {
		$event = $this->createStub(Event::class);
		$this->assertEmpty($this->obj->afterEvent($event, []));
	}

	public function testAfterTrack() {
		$this->assertEmpty($this->obj->afterTrack([]));
	}

	public function testAfterFile() {
		$this->assertEmpty($this->obj->afterFile(1, 1, []));
	}

	public function testBeforeChunk() {
		$chunk = $this->createStub(Chunk::class);
		$this->assertEmpty($this->obj->beforeChunk($chunk, []));
	}

	public function testAfterChunk() {
		$chunk = $this->createStub(Chunk::class);
		$this->assertEmpty($this->obj->afterChunk($chunk, []));
	}

	public function testGetPostProcessor() {
		$this->assertInstanceOf(DefaultPostProcessor::class, $this->obj->getPostProcessor());
	}
}
