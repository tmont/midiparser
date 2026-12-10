<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event\TrackNameEvent;

class TrackNameEventTest extends TestCase {
	private ?TrackNameEvent $obj;

	public function setUp(): void {
		$this->obj = new TrackNameEvent('yay!');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('yay!', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::TRACK_NAME, $this->obj->getSubtype());
	}
}
