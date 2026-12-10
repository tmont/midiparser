<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event\UnknownMetaEvent;

class UnknownMetaEventTest extends TestCase {
	private ?UnknownMetaEvent $obj;

	public function setUp(): void {
		$this->obj = new UnknownMetaEvent('yay!');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('yay!', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::UNKNOWN, $this->obj->getSubtype());
	}
}
