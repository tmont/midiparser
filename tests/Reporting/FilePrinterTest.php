<?php

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;
use Tmont\Midi\MidiException;
use Tmont\Midi\Parsing\Parser;
use Tmont\Midi\Reporting\FilePrinter;
use Tmont\Midi\Reporting\Formatter;

class FilePrinterTest extends TestCase {
	public function testCreateFileObject() {
		$parser = $this->createStub(Parser::class);
		$printer = new FilePrinter(new Formatter(), $parser);
		$file = dirname(__DIR__) . '/data/file.txt';
		$this->assertInstanceOf('SplFileObject', $printer->createFileObject($file));
	}

	public function testPrintDataThrowsMidiException() {
		$parser = $this->createStub(Parser::class);
		$printer = new FakePrinter(new Formatter(), $parser);
		$this->expectException(MidiException::class);
		$printer->faker();
	}

	#[DoesNotPerformAssertions]
	public function testSetFile() {
		$parser = $this->createStub(Parser::class);
		$printer = new FilePrinter(new Formatter(), $parser);
		$printer->setFile(dirname(__DIR__) . '/data/file.txt');
	}
}

class FakePrinter extends FilePrinter {
	public function faker(): void {
		$this->printData('foo');
	}
}
