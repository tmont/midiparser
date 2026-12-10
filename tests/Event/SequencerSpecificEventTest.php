<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event\SequencerSpecificEvent;

class SequencerSpecificEventTest extends TestCase {
	private ?SequencerSpecificEvent $obj;

	public function setUp(): void {
		$this->obj = new SequencerSpecificEvent(array(0x00));
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetParamDescription() {
		$this->assertEquals('read the manufacturer\'s manual', $this->obj->getParamDescription());
	}

	public function testGetSubtype() {
		$this->assertSame(MetaEventType::SEQUENCER_SPECIFIC, $this->obj->getSubtype());
	}
}
