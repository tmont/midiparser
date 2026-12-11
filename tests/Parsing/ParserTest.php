<?php

/** @noinspection PhpMultipleClassesDeclarationsInOneFile */

namespace Tmont\Midi\Tests\Parsing;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use SplFileObject;
use SplTempFileObject;
use Tmont\Midi\Chunk;
use Tmont\Midi\Delta;
use Tmont\Midi\Event\SetTempoEvent;
use Tmont\Midi\Parsing\ParseException;
use Tmont\Midi\Parsing\ParseState;
use Tmont\Midi\Parsing\Parser;

class ParserTest extends TestCase {
	private ?Parser $obj = null;

	public function tearDown(): void {
		$this->obj = null;
	}

	private function createEmptyParser(): Parser {
		return new class extends Parser {
			public function parse(): ?Chunk { return null; }
		};
	}

	private function createFileStub(array $mockedMethods): SplTempFileObject & Stub {
		/** @var SplTempFileObject & Stub $file */
		$file = $this->getStubBuilder(SplTempFileObject::class)
			->onlyMethods($mockedMethods)
			->getStub();

		return $file;
	}

	private function createFileMock(array $mockedMethods): SplTempFileObject&MockObject {
		return $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods($mockedMethods)
			->getMock();
	}

	public function testCreateFileObject() {
		$this->assertInstanceOf(SplFileObject::class, $this->createEmptyParser()->createFileObject(__FILE__));
	}

	public function testLoad() {
		$file = $this->createStub(SplTempFileObject::class);

		$this->obj = $this->createPartialMock(Parser::class, array('parse', 'createFileObject'));
		$this->obj->expects($this->once())
			->method('createFileObject')
			->with(__FILE__)
			->willReturn($file);

		$this->obj->load(__FILE__);
	}

	public function testSetFile() {
		$file = $this->createFileStub([ 'fgets' ]);

		$this->obj = $this->createPartialMock(Parser::class, array('parse', 'afterSetFile'));
		$this->obj->expects($this->once())->method('afterSetFile');
		$this->obj->setFile($file);
	}

	public function testGetSetState() {
		$this->obj = new FakeParser();
		$this->assertEquals(ParseState::EOF, $this->obj->getState());
		$this->obj->testSetState();
		$this->assertEquals(-1, $this->obj->getState());
	}

	public function testReadWithSuccess() {
		$file = $this->createFileMock([ 'fgetc', 'valid' ]);
		$file->expects($this->exactly(2))
			->method('fgetc')
			->willReturnOnConsecutiveCalls('x', 'y');
		$file->expects($this->atLeastOnce())
			->method('valid')
			->willReturn(true);

		$this->obj = new FakeParser();
		$this->obj->setFile($file);
		$this->assertEquals('xy', $this->obj->testReadFalse());
	}

	public function testReadWithLessThanExpectedCount() {
		$file = $this->createFileMock([ 'fgetc', 'valid' ]);
		$file->expects($this->once())
			->method('fgetc')
			->willReturn('x');
		$file->expects($this->exactly(2))
			->method('valid')
			->willReturnOnConsecutiveCalls(true, false);

		$this->obj = new FakeParser();
		$this->obj->setFile($file);
		$this->assertEquals('x', $this->obj->testReadFalse());
	}

	public function testReadWithEpicFail() {
		$file = $this->createFileMock([ 'fgetc', 'valid' ]);
		$file->expects($this->once())
			->method('fgetc')
			->willReturn('x');
		$file->expects($this->exactly(2))
			->method('valid')
			->willReturnOnConsecutiveCalls(true, false);

		$this->obj = new FakeParser();
		$this->obj->setFile($file);

		$this->expectException(ParseException::class);
		$this->expectExceptionMessageIs('Unexpected EOF');
		$this->obj->testReadTrue();
	}

	public function testGetDelta() {
		$file = $this->createFileMock([ 'valid' ]);
		$file->expects($this->exactly(2))
			->method('valid')
			->willReturn(true);

		$this->obj = $this->createPartialMock(FakeParser::class, [ 'read' ]);
		$this->obj->expects($this->exactly(2))
			->method('read')
			->willReturnOnConsecutiveCalls(pack('C', 0x81), pack('C', 0x7F));

		$this->obj->setFile($file);

		$this->assertEquals(255, $this->obj->testGetDelta());
	}

	public function testDefaultState() {
		$this->assertEquals(ParseState::EOF, $this->createEmptyParser()->getState());
	}

}

class FakeParser extends Parser {
	public function parse(): ?Chunk {
		return null;
	}

	public function testGetDelta(): int {
		return $this->getDelta();
	}

	public function testReadFalse(): ?string {
		return $this->read(2);
	}

	public function testReadTrue(): ?string {
		return $this->read(2, true);
	}

	public function testSetState(): void {
		$this->setState(-1);
	}
}
