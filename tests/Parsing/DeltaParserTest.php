<?php

namespace Tmont\Midi\Tests\Parsing;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Delta;
use Tmont\Midi\Parsing\DeltaParser;
use Tmont\Midi\Parsing\ParseState;

class DeltaParserTest extends TestCase {
	private ?DeltaParser $obj;

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testDefaultState() {
		$this->obj = new DeltaParser();
		$this->assertEquals(ParseState::EOF, $this->obj->getState());
	}

	public function testParse() {
		$this->obj = $this->createPartialMock(DeltaParser::class, array('getDelta', 'getDeltaChunk'));
		$this->obj->expects($this->once())
			->method('getDelta')
			->willReturn(10);
		$this->obj->expects($this->once())
			->method('getDeltaChunk')
			->with(10)
			->willReturn('bar');

		$this->assertEquals('bar', $this->obj->parse());
	}

	public function testGetDeltaChunk() {
		$this->obj = new DeltaParser();
		$chunk = $this->obj->getDeltaChunk(10);
		$this->assertInstanceOf(Delta::class, $chunk);
	}
}
