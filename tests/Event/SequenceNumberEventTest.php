<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event\SequenceNumberEvent;

class SequenceNumberEventTest extends TestCase {
	private ?SequenceNumberEvent $obj;

	public function setUp(): void {
		$this->obj = new SequenceNumberEvent(13, 216);
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('most significant bits: 13, least significant bits: 216', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::SEQUENCE_NUMBER, $this->obj->getSubtype());
	}
}
