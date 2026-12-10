<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\MarkerEvent;
use Tmont\Midi\Event\MetaEventType;

class MarkerEventTest extends TestCase {
	private ?MarkerEvent $obj;

	public function setUp(): void {
		$this->obj = new MarkerEvent('yay!');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('yay!', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::MARKER, $this->obj->getSubtype());
	}
}
