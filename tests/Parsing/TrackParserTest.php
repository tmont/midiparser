<?php

namespace Tmont\Midi\Tests\Parsing;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SplTempFileObject;
use Tmont\Midi\Chunk;
use Tmont\Midi\Delta;
use Tmont\Midi\Event\EndOfTrackEvent;
use Tmont\Midi\Parsing\DeltaParser;
use Tmont\Midi\Parsing\EventParser;
use Tmont\Midi\Parsing\ParseException;
use Tmont\Midi\Parsing\StateException;
use Tmont\Midi\Parsing\TrackParser;
use Tmont\Midi\Parsing\ParseState;
use Tmont\Midi\TrackHeader;

class TrackParserTest extends TestCase {
	private ?TrackParser $obj;

	public function setUp(): void {
		$this->obj = new TrackParser();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testGetters() {
		$this->assertEquals(0, $this->obj->getExpectedTrackLength());
		$this->assertEquals(0, $this->obj->getParsedTrackLength());
	}

	public function testAfterSetFile() {
		$file = $this->createStub(SplTempFileObject::class);
		$deltaParser = $this->createPartialMock(DeltaParser::class, array('setFile'));
		$deltaParser->expects($this->once())
			->method('setFile')
			->with($file);

		$eventParser = $this->createPartialMock(EventParser::class, array('setFile'));
		$eventParser->expects($this->once())
			->method('setFile')
			->with($file);

		$this->obj = new TrackParser($eventParser, $deltaParser);
		$this->obj->setFile($file);
	}

	public function testParseTrackHeader() {
		$header = pack('C4', 0x4D, 0x54, 0x72, 0x6B);
		$header .= pack('C4', 0x00, 0x00, 0x00, 0x05);

		$chunk = $this->obj->parseTrackHeader($header);

		$this->assertEquals(5, $chunk->getSize());
	}

	public function testParseTrackHeaderWithInvalidHeaderLength() {
		$this->expectException(InvalidArgumentException::class);
		$this->obj->parseTrackHeader('foo');
	}

	public function testParseTrackHeaderWithInvalidHeader() {
		$header = pack('C4', 0x4D, 0x54, 0x72, 0x6C);
		$header .= pack('C4', 0x00, 0x00, 0x00, 0x05);

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('Invalid track header, expected [4D 54 72 6B]');
		$this->obj->parseTrackHeader($header);
	}

	public function testParseWhileInTrackHeaderState() {
		$expectedChunk = $this->createPartialMock(TrackHeader::class, array('getSize'));
		$expectedChunk->expects($this->once())
			->method('getSize')
			->willReturn(10);

		$this->obj = $this->createPartialMock(TrackParser::class, array('getState', 'setState', 'parseTrackHeader', 'read'));
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::TRACK_HEADER);
		$this->obj->expects($this->once())
			->method('setState')
			->with(ParseState::DELTA);
		$this->obj->expects($this->once())
			->method('parseTrackHeader')
			->with('foo')
			->willReturn($expectedChunk);
		$this->obj->expects($this->once())
			->method('read')
			->with(TrackHeader::LENGTH, true)
			->willReturn('foo');

		$chunk = $this->obj->parse();

		$this->assertEquals($expectedChunk, $chunk);
	}

	public function testParseWhileInDeltaState() {
		$expectedChunk = $this->createPartialMock(Delta::class, array('getLength'));
		$expectedChunk->expects($this->once())
			->method('getLength')
			->willReturn(10);

		$deltaParser = $this->createPartialMock(DeltaParser::class, array('parse'));
		$deltaParser->expects($this->once())
			->method('parse')
			->willReturn($expectedChunk);

		$this->obj = $this->getMockBuilder(TrackParser::class)
			->onlyMethods([ 'getState', 'setState', 'checkTrackLength' ])
			->setConstructorArgs([ null, $deltaParser ])
			->getMock();
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::DELTA);
		$this->obj->expects($this->once())
			->method('setState')
			->with(ParseState::EVENT);
		$this->obj->expects($this->once())
			->method('checkTrackLength')
			->with(10);

		$chunk = $this->obj->parse();
		$this->assertEquals($expectedChunk, $chunk);
	}

	public function testParseWithExceedingTrackLength() {
		$expectedChunk = $this->createPartialMock(Chunk::class, array('getLength', 'getData', '__toString', 'toBinary'));
		$expectedChunk->expects($this->once())
			->method('getLength')
			->willReturn(10);

		$eventParser = $this->createPartialMock(EventParser::class, array('parse'));
		$eventParser->expects($this->once())
			->method('parse')
			->willReturn($expectedChunk);

		$this->obj = $this->getMockBuilder(TrackParser::class)
			->onlyMethods(['getState', 'getExpectedTrackLength', 'getParsedTrackLength'])
			->setConstructorArgs([$eventParser])
			->getMock();
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::EVENT);
		$this->obj->expects($this->once())
			->method('getExpectedTrackLength')
			->willReturn(10);
		$this->obj->expects($this->once())
			->method('getParsedTrackLength')
			->willReturn(11);

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('Track data exceeds expected length (11/10)');
		$this->obj->parse();
	}

	public function testParseWhileInEventState1() {
		$expectedChunk = $this->createPartialMock(Chunk::class, array('getLength', 'getData', '__toString', 'toBinary'));
		$expectedChunk->expects($this->once())
			->method('getLength')
			->willReturn(10);

		$eventParser = $this->createPartialMock(EventParser::class, array('parse'));
		$eventParser->expects($this->once())
			->method('parse')
			->willReturn($expectedChunk);

		$this->obj = $this->getMockBuilder(TrackParser::class)
			->onlyMethods(['getState', 'setState', 'getExpectedTrackLength', 'getParsedTrackLength'])
			->setConstructorArgs([$eventParser])
			->getMock();
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::EVENT);
		$this->obj->expects($this->once())
			->method('setState')
			->with(ParseState::DELTA);

		//not necessary, but gets coverage on checkTrackLength()
		$this->obj->expects($this->exactly(2))
			->method('getExpectedTrackLength')
			->willReturn(10);
		$this->obj->expects($this->exactly(2))
			->method('getParsedTrackLength')
			->willReturn(1);

		$this->assertEquals($expectedChunk, $this->obj->parse());
	}

	public function testParseWhileInEventStateWithValidEndOfTrack() {
		$expectedChunk = $this->createPartialMock(EndOfTrackEvent::class, array('getLength'));
		$expectedChunk->expects($this->once())
			->method('getLength')
			->willReturn(10);

		$eventParser = $this->createPartialMock(EventParser::class, array('parse'));
		$eventParser->expects($this->once())
			->method('parse')
			->willReturn($expectedChunk);


		$this->obj = $this->getMockBuilder(TrackParser::class)
			->onlyMethods([ 'getState', 'setState', 'checkTrackLength', 'getExpectedTrackLength', 'getParsedTrackLength' ])
			->setConstructorArgs( [$eventParser ])
			->getMock();
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::EVENT);
		$this->obj->expects($this->once())
			->method('setState')
			->with(ParseState::TRACK_HEADER);

		$this->obj->expects($this->once())
			->method('checkTrackLength')
			->with(10);

		//simulate end of track
		$this->obj->expects($this->once())
			->method('getParsedTrackLength')
			->willReturn(10);
		$this->obj->expects($this->once())
			->method('getExpectedTrackLength')
			->willReturn(10);

		$this->assertEquals($expectedChunk, $this->obj->parse());
	}

	public function testParseWhileInEventStateWithInvalidEndOfTrack() {
		$expectedChunk = $this->createPartialMock(Chunk::class, array('getLength', 'toBinary', 'getData', '__toString'));
		$expectedChunk->expects($this->once())
			->method('getLength')
			->willReturn(10);

		$eventParser = $this->createPartialMock(EventParser::class, array('parse'));
		$eventParser->expects($this->once())
			->method('parse')
			->willReturn($expectedChunk);

		$this->obj = $this->getMockBuilder(TrackParser::class)
			->onlyMethods(['getState', 'checkTrackLength', 'getExpectedTrackLength', 'getParsedTrackLength'])
			->setConstructorArgs([ $eventParser ])
			->getMock();
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::EVENT);

		$this->obj->expects($this->once())
			->method('checkTrackLength')
			->with(10);

		//simulate end of track
		$this->obj->expects($this->once())
			->method('getParsedTrackLength')
			->willReturn(10);
		$this->obj->expects($this->once())
			->method('getExpectedTrackLength')
			->willReturn(10);

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('Expected end of track');
		$this->obj->parse();
	}

	public function testParseWhileInInvalidState() {
		$this->obj = $this->createPartialMock(TrackParser::class, array('getState'));
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(-1);

		$this->expectException(StateException::class);
		$this->expectExceptionMessageIs('Invalid state: -1');
		$this->obj->parse();
	}

	public function testDefaultState() {
		$this->assertEquals(ParseState::TRACK_HEADER, $this->obj->getState());
	}
}
