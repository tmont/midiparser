<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\EndOfTrackEvent;
use Tmont\Midi\Event\MetaEventType;

class EndOfTrackEventTest extends TestCase {
	private ?EndOfTrackEvent $obj;

	public function setUp(): void {
		$this->obj = new EndOfTrackEvent();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::END_OF_TRACK, $this->obj->getSubtype());
	}
}
