<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\InstrumentNameEvent;
use Tmont\Midi\Event\MetaEventType;

class InstrumentNameEventTest extends TestCase {
	private ?InstrumentNameEvent $obj;

	public function setUp(): void {
		$this->obj = new InstrumentNameEvent('yay!');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('yay!', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::INSTRUMENT_NAME, $this->obj->getSubtype());
	}
}
