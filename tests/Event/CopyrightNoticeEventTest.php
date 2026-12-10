<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\CopyrightNoticeEvent;
use Tmont\Midi\Event\MetaEventType;

class CopyrightNoticeEventTest extends TestCase {
	private ?CopyrightNoticeEvent $obj;

	public function setUp(): void {
		$this->obj = new CopyrightNoticeEvent('© Tommy Montgomery');
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('© Tommy Montgomery', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::COPYRIGHT_NOTICE, $this->obj->getSubtype());
	}
}
