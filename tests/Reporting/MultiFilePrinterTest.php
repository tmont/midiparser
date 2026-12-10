<?php

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\TestCase;
use SplTempFileObject;
use Tmont\Midi\FileHeader;
use Tmont\Midi\Parsing\Parser;
use Tmont\Midi\Reporting\MultiFilePrinter;
use Tmont\Midi\Reporting\Formatter;

class MultiFilePrinterTest extends TestCase {
	public function testCreateFileObject() {
		$parser = $this->createStub(Parser::class);
		$printer = new MultiFilePrinter(new Formatter(), $parser, dirname(__FILE__));
		$file = dirname(__DIR__) . '/data/file.txt';
		$this->assertInstanceOf('SplFileObject', $printer->createFileObject($file));
	}

	public function testPrintNext() {
		$fileHeader = $this->createStub(FileHeader::class);

		$formatter = $this->createPartialMock(
			Formatter::class,
			array(
				'beforeFile',
				'afterFile',
				'beforeFileHeader',
				'beforeChunk',
				'formatFileHeader',
				'afterChunk',
				'afterFileHeader'
			)
		);

		$formatter->expects($this->once())
			->method('beforeFile')
			->willReturn('foo');
		$formatter->expects($this->once())
			->method('afterFile')
			->willReturn('bar');
		$formatter->expects($this->once())
			->method('beforeFileHeader')
			->with($fileHeader);
		$formatter->expects($this->once())
			->method('formatFileHeader')
			->with($fileHeader);
		$formatter->expects($this->once())
			->method('afterFileHeader')
			->with($fileHeader);
		$formatter->expects($this->once())
			->method('afterChunk')
			->with($fileHeader);
		$formatter->expects($this->once())
			->method('beforeChunk')
			->with($fileHeader);

		$file = $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods([ 'fwrite' ])
			->getMock();
		$file->expects($this->atLeastOnce())
			->method('fwrite');

		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->exactly(2))
			->method('parse')
			->willReturnOnConsecutiveCalls($fileHeader, null);

		$printer = $this->getMockBuilder(MultiFilePrinter::class)
			->onlyMethods([ 'createFileObject' ])
			->setConstructorArgs([ $formatter, $parser ])
			->getMock();
		$printer->expects($this->exactly(3))
			->method('createFileObject')
			->willReturn($file);

		$printer->setParameter('max_file_size', 5);

		$this->assertTrue($printer->printNext());
		$this->assertFalse($printer->printNext());
	}
}
