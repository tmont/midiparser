<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Tmont\Midi\Event\EventType;
use Tmont\Midi\Event\MetaEvent;
use Tmont\Midi\Event\MetaEventType;

class MetaEventTest extends TestCase {
	private ?MetaEvent $obj;

	private function createMockEvent(): MockObject & MetaEvent {
		return $this->getMockBuilder(MetaEvent::class)
			->onlyMethods([ 'getParamDescription', 'getSubtype' ])
			->setConstructorArgs([ str_repeat('x', 255) ])
			->getMock();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testToString() {
		$this->obj = $this->createMockEvent();

		$this->obj->expects($this->once())
			->method('getParamDescription')
			->willReturn('foo');

		$this->obj->expects($this->once())
			->method('getSubtype')
			->willReturn(MetaEventType::SEQUENCE_NUMBER);

		$this->assertEquals(
			MetaEventType::getEventTypeName(MetaEventType::SEQUENCE_NUMBER) . ': foo',
			$this->obj->__toString()
		);
	}

	public function testToBinary() {
		$this->obj = $this->getMockBuilder(MetaEvent::class)
			->onlyMethods([ 'getParamDescription', 'getSubtype' ])
			->setConstructorArgs([ [ 0x43, 0x12, 0xA9 ] ])
			->getMock();

		$this->obj->expects($this->once())
			->method('getSubtype')
			->willReturn(MetaEventType::SEQUENCE_NUMBER);

		$this->assertEquals(
			pack(
				'C*',
				EventType::META,
				MetaEventType::SEQUENCE_NUMBER,
				0x03,
				0x43,
				0x12,
				0xA9,
			),
			$this->obj->toBinary(),
		);
	}

	public function testToBinaryWithAsciiText() {
		$this->obj = $this->createMockEvent();

		$this->obj->expects($this->once())
			->method('getSubtype')
			->willReturn(MetaEventType::SEQUENCE_NUMBER);

		$this->assertEquals(
			pack(
				'C*',
				EventType::META,
				MetaEventType::SEQUENCE_NUMBER,
				0x81,
				0x7F
			) . str_repeat('x', 255),
			$this->obj->toBinary()
		);
	}

	public function testGetData() {
		$this->obj = $this->createMockEvent();

		$this->obj->expects($this->once())
			->method('getSubtype')
			->willReturn(MetaEventType::SEQUENCE_NUMBER);

		$this->assertEquals(
			array(
				MetaEventType::SEQUENCE_NUMBER,
				255,
				str_repeat('x', 255)
			),
			$this->obj->getData()
		);
	}

	public function testGetLength() {
		$event = new class(str_repeat('x', 255)) extends MetaEvent {
			public function getSubtype(): int { return 0; }
			public function getParamDescription(): string { return ''; }
		};
		$this->assertEquals(259, $event->getLength());
	}

	public function testGetType() {
		$event = new class('x') extends MetaEvent {
			public function getSubtype(): int { return 0; }
			public function getParamDescription(): string { return ''; }
		};
		$this->assertSame(EventType::META, $event->getType());
	}
}
