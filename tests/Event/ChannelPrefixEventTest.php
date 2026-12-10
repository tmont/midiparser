<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\ChannelPrefixEvent;
use Tmont\Midi\Event\MetaEventType;

class ChannelPrefixEventTest extends TestCase {
	private ?ChannelPrefixEvent $obj;

	public function setUp(): void {
		$this->obj = new ChannelPrefixEvent(7);
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('channel: 7', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::CHANNEL_PREFIX, $this->obj->getSubtype());
	}
}
