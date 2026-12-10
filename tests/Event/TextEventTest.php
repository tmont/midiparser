<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event\TextEvent;

class TextEventTest extends TestCase {
	private ?TextEvent $obj;

	public function setUp(): void {
		$this->obj = new TextEvent('foobar!');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('foobar!', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::TEXT_EVENT, $this->obj->getSubtype());
	}
}
