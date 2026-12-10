<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event\SetTempoEvent;

class SetTempoEventTest extends TestCase {
	private ?SetTempoEvent $obj;

	public function setUp(): void {
		$this->obj = new SetTempoEvent(666666);
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('90 BPM', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::SET_TEMPO, $this->obj->getSubtype());
	}
}
