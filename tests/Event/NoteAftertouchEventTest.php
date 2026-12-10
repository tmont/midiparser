<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\EventType;
use Tmont\Midi\Event\NoteAftertouchEvent;
use Tmont\Midi\Util\Note;

class NoteAftertouchEventTest extends TestCase {
	private ?NoteAftertouchEvent $obj;

	public function setUp(): void {
		$this->obj = new NoteAftertouchEvent(1, Note::A4, 0x64);
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('A4 with amount 100', $this->obj->getParamDescription());
	}

	public function testGetType() {
		$this->assertSame(EventType::NOTE_AFTERTOUCH, $this->obj->getType());
	}
}
