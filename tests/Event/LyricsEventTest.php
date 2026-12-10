<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\LyricsEvent;
use Tmont\Midi\Event\MetaEventType;

class LyricsEventTest extends TestCase {
	private ?LyricsEvent $obj;

	public function setUp(): void {
		$this->obj = new LyricsEvent('yay!');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('yay!', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::LYRICS, $this->obj->getSubtype());
	}
}
