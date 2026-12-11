<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\ChannelEvent;
use Tmont\Midi\Event\EventType;

class ChannelEventTest extends TestCase {
	private ?ChannelEvent $obj;

	private array $ctorArgs = [ 1, 0x50, 0x64 ];

	public function tearDown(): void {
		$this->obj = null;
	}

	private function createEmptyChannelEvent(): ChannelEvent {
		return new class(...$this->ctorArgs) extends ChannelEvent {
			public function getType(): int { throw new \Exception(); }
			public function getParamDescription(): string { throw new \Exception(); }
		};
	}

	public function testToString() {
		$this->obj = $this->getMockBuilder(ChannelEvent::class)
			->onlyMethods(['getParamDescription', 'getType'])
			->setConstructorArgs($this->ctorArgs)
			->getMock();

		$this->obj->expects($this->once())
			->method('getType')
			->willReturn(EventType::NOTE_OFF);
		$this->obj->expects($this->once())
			->method('getParamDescription')
			->willReturn('bar');

		$this->assertEquals(EventType::getEventName(EventType::NOTE_OFF) . ' (channel 1): bar', $this->obj->__toString());
	}

	public function testToBinary() {
		$this->obj = $this->getMockBuilder(ChannelEvent::class)
			->onlyMethods(['getParamDescription', 'getType'])
			->setConstructorArgs($this->ctorArgs)
			->getMock();

		$this->obj->expects($this->once())
			->method('getType')
			->willReturn(EventType::NOTE_OFF);
		$this->assertEquals(pack('C3', EventType::NOTE_OFF | 1, 0x50, 0x64), $this->obj->toBinary());
	}

	public function testGetData() {
		$this->obj = $this->createEmptyChannelEvent();
		$this->assertEquals($this->ctorArgs, $this->obj->getData());
	}

	public function testGetLength() {
		$this->obj = $this->createEmptyChannelEvent();
		$this->assertSame(3, $this->obj->getLength());
	}

	public function testSetContinuation() {
		$this->obj = $this->createEmptyChannelEvent();
		$this->obj->setContinuation(true);
		$this->assertTrue($this->obj->isContinuation());
		$this->obj->setContinuation(false);
		$this->assertFalse($this->obj->isContinuation());
	}
}
