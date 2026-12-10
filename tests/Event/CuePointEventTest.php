<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\CuePointEvent;
use Tmont\Midi\Event\MetaEventType;

class CuePointEventTest extends TestCase {
	private ?CuePointEvent $obj;

	public function setUp(): void {
		$this->obj = new CuePointEvent('yay!');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('yay!', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::CUE_POINT, $this->obj->getSubtype());
	}
}
