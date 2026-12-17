<?php

namespace Tmont\Midi\Tests\Parsing;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SplTempFileObject;
use Tmont\Midi\Chunk;
use Tmont\Midi\FileHeader;
use Tmont\Midi\Parsing\FileParser;
use Tmont\Midi\Parsing\ParseException;
use Tmont\Midi\Parsing\ParseState;
use Tmont\Midi\Parsing\StateException;
use Tmont\Midi\Parsing\TrackParser;

class FileParserTest extends TestCase {
	private ?FileParser $obj;

	protected function setUp(): void {
		$this->obj = new FileParser();
	}

	protected function tearDown(): void {
		$this->obj = null;
	}

	private function commonStateTest($state): void {
		$chunk = $this->createStub(Chunk::class);

		$trackParser = $this->createPartialMock(TrackParser::class, array('parse', 'getState'));
		$trackParser->expects($this->once())
			->method('parse')
			->willReturn($chunk);
		$trackParser->expects($this->once())
			->method('getState')
			->willReturn(-1);

		$this->obj = $this->getMockBuilder(FileParser::class)
			->onlyMethods([ 'getState', 'setState' ])
			->setConstructorArgs([ $trackParser ])
			->getMock();
		$this->obj->expects($this->atLeastOnce())
			->method('getState')
			->willReturn($state);
		$this->obj->expects($this->atLeastOnce())
			->method('setState')
			->with(-1);

		$parseChunk = $this->obj->parse();

		$this->assertEquals($chunk, $parseChunk);
	}

	public function testGetters() {
		$this->assertEquals(0, $this->obj->getTracksExpected());
		$this->assertEquals(0, $this->obj->getTracksParsed());
	}

	public function testLoad() {
		$file = $this->createStub(SplTempFileObject::class);
		$trackParser = $this->createPartialMock(TrackParser::class, array('setFile'));

		//called by afterLoad()
		$trackParser->expects($this->once())
			->method('setFile')
			->with($file);

		$this->obj = new FileParser($trackParser);
		$this->obj->load($file);
	}

	public function testParseFileHeader() {
		$header = pack('C4', 0x4D, 0x54, 0x68, 0x64); //header
		$header .= pack('C4', 0x00, 0x00, 0x00, 0x06); //chunk size
		$header .= pack('C2', 0x00, 0x01); //format
		$header .= pack('C2', 0x00, 0x02); //tracks
		$header .= pack('C2', 0x00, 0xF0); //time division

		$chunk = $this->obj->parseFileHeader($header);
		$this->assertInstanceOf(FileHeader::class, $chunk);

		list($format, $tracks, $timeDivision) = $chunk->getData();
		$this->assertEquals(1, $format);
		$this->assertEquals(2, $tracks);
		$this->assertEquals(240, $timeDivision);
	}

	public function testParseFileHeaderWithInvalidHeaderSize() {
		$this->expectException(InvalidArgumentException::class);
		$this->obj->parseFileHeader('x');
	}

	public function testParseFileHeaderWithInvalidHeader() {
		$header = pack('C4', 0x4D, 0x54, 0x68, 0x65); //header
		$header .= pack('C4', 0x00, 0x00, 0x00, 0x06); //chunk size
		$header .= pack('C2', 0x00, 0x01); //format
		$header .= pack('C2', 0x00, 0x02); //tracks
		$header .= pack('C2', 0x00, 0xF0); //time division

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('Invalid file header, expected byte sequence [4D 54 68 64]');
		$this->obj->parseFileHeader($header);
	}

	public function testParseFileHeaderWithInvalidChunkSize() {
		$header = pack('C4', 0x4D, 0x54, 0x68, 0x64); //header
		$header .= pack('C4', 0x00, 0x00, 0x00, 0x07); //chunk size
		$header .= pack('C2', 0x00, 0x01); //format
		$header .= pack('C2', 0x00, 0x02); //tracks
		$header .= pack('C2', 0x00, 0xF0); //time division

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('File header chunk size must be [00 00 00 06]');
		$this->obj->parseFileHeader($header);
	}

	public function testParseFileHeaderWithInvalidFormat() {
		$header = pack('C4', 0x4D, 0x54, 0x68, 0x64); //header
		$header .= pack('C4', 0x00, 0x00, 0x00, 0x06); //chunk size
		$header .= pack('C2', 0x07, 0x01); //format
		$header .= pack('C2', 0x00, 0x02); //tracks
		$header .= pack('C2', 0x00, 0xF0); //time division


		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('MIDI file format must be 0, 1 or 2 (got ' . 0x701 . ')');
		$this->obj->parseFileHeader($header);
	}

	public function testParseWhileInFileHeaderState() {
		$header = new FileHeader(0, 1, 240);

		$this->obj = $this->createPartialMock(FileParser::class, array('getState', 'read', 'parseFileHeader'));
		$this->obj->expects($this->once())
			->method('read')
			->with(14, true)
			->willReturn('foo');
		$this->obj->expects($this->once())
			->method('parseFileHeader')
			->with('foo')
			->willReturn($header);
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::FILE_HEADER);

		$chunk = $this->obj->parse();
		$this->assertSame($header, $chunk);
	}

	public function testParseWhileInTrackHeaderState() {
		$chunk = $this->createStub(Chunk::class);

		$trackParser = $this->createPartialMock(TrackParser::class, array('parse', 'getState'));
		$trackParser->expects($this->once())
			->method('parse')
			->willReturn($chunk);
		$trackParser->expects($this->once())
			->method('getState')
			->willReturn(ParseState::TRACK_HEADER);

		$this->obj = $this->getMockBuilder(FileParser::class)
			->onlyMethods([ 'getState', 'setState', 'getTracksExpected', 'getTracksParsed' ])
			->setConstructorArgs([ $trackParser ])
			->getMock();
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::TRACK_HEADER);
		$this->obj->expects($this->once())
			->method('setState')
			->with(ParseState::EOF);

		//fake like we've parsed all of the tracks in the file
		$this->obj->expects($this->once())
			->method('getTracksExpected')
			->willReturn(3);
		$this->obj->expects($this->once())
			->method('getTracksParsed')
			->willReturn(3);

		$parseChunk = $this->obj->parse();

		$this->assertEquals($chunk, $parseChunk);
	}

	public function testParseWhileInDeltaState() {
		$this->commonStateTest(ParseState::DELTA);
	}

	public function testParseWhileInEventState() {
		$this->commonStateTest(ParseState::EVENT);
	}

	public function testParseWhileInEofState() {
		$file = $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods([ 'fgetc', 'eof' ])
			->getMock();
		$file->expects($this->once())
			->method('fgetc');
		$file->expects($this->once())
			->method('eof')
			->willReturn(true);

		$this->obj = $this->createPartialMock(FileParser::class, array('getState'));
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::EOF);
		$this->obj->setFile($file);

		$this->assertNull($this->obj->parse());
	}

	public function testParseWhileInEofStateWhenFileIsNotAtEof() {
		$file = $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods(['fgetc', 'eof'])
			->getMock();
		$file->expects($this->once())
			->method('fgetc')
			->willReturn('x');
		$file->expects($this->once())
			->method('eof')
			->willReturn(false);

		$this->obj = $this->createPartialMock(FileParser::class, array('getState'));
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::EOF);

		$this->obj->setFile($file);

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('Expected EOF: got byte "0x78"');
		$this->obj->parse();
	}

	public function testParseDoesNotThrowForDataPastEOF() {
		$file = $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods([ 'fgetc', 'eof' ])
			->getMock();
		$file->expects($this->once())
			->method('fgetc')
			->willReturn('x');
		$file->expects($this->once())
			->method('eof')
			->willReturn(false);

		$this->obj = $this->createPartialMock(FileParser::class, array('getState'));
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(ParseState::EOF);

		$this->obj->setFile($file);
		$this->obj->setThrowOnExpectedEOF(false);

		$this->assertNull($this->obj->parse());
	}

	public function testParseWithInvalidState() {
		$this->obj = $this->createPartialMock(FileParser::class, array('getState'));
		$this->obj->expects($this->once())
			->method('getState')
			->willReturn(-1);

		$this->expectException(StateException::class);
		$this->obj->parse();
	}

	public function testDefaultState() {
		$this->assertEquals(ParseState::FILE_HEADER, $this->obj->getState());
	}
}
