<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\EventType;
use Tmont\Midi\Event\PitchBendEvent;

class PitchBendEventTest extends TestCase {
	private ?PitchBendEvent $obj;

	public function setUp(): void {
		$this->obj = new PitchBendEvent(1, 0xFFFF, 0xFFFF);
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('+100 cents', $this->obj->getParamDescription());
	}

	public function testGetType() {
		$this->assertSame(EventType::PITCH_BEND, $this->obj->getType());
	}
}
