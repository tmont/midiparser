<?php

namespace Tmont\Midi\Tests\Parsing;

use Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use SplTempFileObject;
use Tmont\Midi\Event\ChannelEvent;
use Tmont\Midi\Event\EventFactory;
use Tmont\Midi\Event\MetaEvent;
use Tmont\Midi\Event\SystemExclusiveEvent;
use Tmont\Midi\Parsing\ParseException;
use Tmont\Midi\Parsing\ParseState;
use Tmont\Midi\Parsing\EventParser;

class EventParserTest extends TestCase {
	private ?EventParser $obj;

	public function setUp(): void {
		$this->obj = new EventParser();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	private function createEmptyChannelEvent(): ChannelEvent {
		return new class(1, 2) extends ChannelEvent {
			public function getType(): int { throw new Exception(); }
			public function getParamDescription(): string { throw new Exception(); }
		};
	}

	private function verifyChannelAndContinuation(
		SplTempFileObject&MockObject $file,
		EventFactory $eventFactory,
		array $bytes,
		ChannelEvent $event1,
		ChannelEvent $event2,
	): void {
		$this->obj = $this->getMockBuilder(EventParser::class)
			->onlyMethods([ 'read' ])
			->setConstructorArgs([ $eventFactory ])
			->getMock();

		$this->obj->expects($this->exactly(4))
			->method('read')
			->willReturnOnConsecutiveCalls(...$bytes);

		// continuation event
		$file->expects($this->once())
			->method('fseek')
			->with(-1, SEEK_CUR);

		$this->obj->setFile($file);
		$this->assertEquals($event1, $this->obj->parse());
		$this->assertEquals($event2, $this->obj->parse());
	}

	public function testDefaultState() {
		$this->assertEquals(ParseState::EOF, $this->obj->getState());
	}

	public function testParseNormalChannelEvent() {
		$file = $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods(['fseek'])
			->getMock();

		$bytes = [
			pack('C', 0x80),
			pack('C2', 0x64, 0x65),
			pack('C', 0x64),
			pack('C2', 0x64, 0x00),
		];

		$event1 = $this->createEmptyChannelEvent();
		$event2 = $this->createPartialMock(ChannelEvent::class, array('setContinuation', 'getType', 'getParamDescription'));
		$event2->expects($this->once())
			->method('setContinuation');

		$channelEventFactory = $this->createPartialMock(EventFactory::class, array('createChannelEvent'));
		$channelEventFactory
			->expects($this->exactly(2))
			->method('createChannelEvent')
			->willReturnOnConsecutiveCalls($event1, $event2);

		$this->verifyChannelAndContinuation($file, $channelEventFactory, $bytes, $event1, $event2);
	}

	public function testParseSpecialChannelEvent() {
		$file = $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods([ 'fseek' ])
			->getMock();

		$bytes = [
			pack('C', 0xC0),
			pack('C', 0x64),
			pack('C', 0x64),
			pack('C', 0x64),
		];

		$event1 = $this->createEmptyChannelEvent();
		$event2 = $this->createPartialMock(ChannelEvent::class, array('setContinuation', 'getType', 'getParamDescription'));
		$event2->expects($this->once())
			->method('setContinuation');

		$channelEventFactory = $this->createPartialMock(EventFactory::class, array('createChannelEvent'));
		$channelEventFactory
			->expects($this->exactly(2))
			->method('createChannelEvent')
			->with(0xC0, 0x00, 0x64, null)
			->willReturnOnConsecutiveCalls($event1, $event2);

		$this->verifyChannelAndContinuation($file, $channelEventFactory, $bytes, $event1, $event2);
	}

	public function testParseChannelEventWithoutContinuation() {
		//normal channel event
		$this->obj = $this->createPartialMock(EventParser::class, array('read'));
		$this->obj->expects($this->once())
			->method('read')
			->with(1, true)
			->willReturn(chr(0x7F));

		$this->expectException(ParseException::class);
		$this->obj->parse();
	}

	public function testParseMetaEvent() {
		$event = new class extends MetaEvent {
			public function getSubtype(): int { return -1; }
			public function getParamDescription(): string { return ''; }
		};

		$eventFactory = $this->createPartialMock(EventFactory::class, array('createMetaEvent'));
		$eventFactory
			->expects($this->once())
			->method('createMetaEvent')
			->with(0x20, pack('C3', 0x21, 0x22, 0x23))
			->willReturn($event);

		$invocationCount = 0;

		$this->obj = $this->getMockBuilder(EventParser::class)
			->onlyMethods([ 'read', 'getDelta' ])
			->setConstructorArgs([ $eventFactory ])
			->getMock();

		// feels like there ought to be a better way to do this...
		$this->obj->expects($this->exactly(3))
			->method('read')
			->willReturnCallback(function() use (&$invocationCount) {
				$invocationCount++;
				if ($invocationCount === 1) {
					$this->assertArraysAreEqual([ 1, true ], func_get_args());
					return pack('C', 0XFF);
				}
				if ($invocationCount === 2) {
					$this->assertArraysAreEqual([ 1, true ], func_get_args());
					return pack('C', 0x20);
				}
				if ($invocationCount === 3) {
					$this->assertArraysAreEqual([ 3, true ], func_get_args());
					return pack('C3', 0x21, 0x22, 0x23);
				}

				// should not happen
				throw new Exception();
			});

		$this->obj->expects($this->once())
			->method('getDelta')
			->willReturn(3);

		$this->assertSame($event, $this->obj->parse());
	}

	public function testParseSystemExclusiveEvent() {
		$event = new SystemExclusiveEvent([]);

		$eventFactory = $this->createPartialMock(EventFactory::class, array('createSystemExclusiveEvent'));
		$eventFactory
			->expects($this->once())
			->method('createSystemExclusiveEvent')
			->with(array('f', 'o', 'o'))
			->willReturn($event);

		$invocationCount = 0;

		$this->obj = $this->getMockBuilder(EventParser::class)
			->onlyMethods([ 'read', 'getDelta' ])
			->setConstructorArgs([ $eventFactory ])
			->getMock();

		// feels like there ought to be a better way to do this...
		$this->obj->expects($this->exactly(2))
			->method('read')
			->willReturnCallback(function () use (&$invocationCount) {
				$invocationCount++;
				if ($invocationCount === 1) {
					$this->assertArraysAreEqual([1, true], func_get_args());
					return pack('C', 0XF0);
				}
				if ($invocationCount === 2) {
					$this->assertArraysAreEqual([3, true], func_get_args());
					return 'foo';
				}

				// should not happen
				throw new Exception();
			});

		$this->obj->expects($this->once())
			->method('getDelta')
			->willReturn(3);

		$this->assertSame($event, $this->obj->parse());
	}

	public function testParseUnknownEvent() {
		//normal channel event
		$this->obj = $this->createPartialMock(EventParser::class, array('read'));
		$this->obj->expects($this->once())
			->method('read')
			->with(1, true)
			->willReturn(pack('C', 0xF3));

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('Unsupported event type: 0xF3');
		$this->obj->parse();
	}
}
