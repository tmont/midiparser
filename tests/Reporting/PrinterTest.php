<?php

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Delta;
use Tmont\Midi\Event;
use Tmont\Midi\FileHeader;
use Tmont\Midi\Parsing\Parser;
use Tmont\Midi\Reporting\PostProcessor;
use Tmont\Midi\Reporting\Printer;
use Tmont\Midi\Reporting\Formatter;
use Tmont\Midi\TrackHeader;

class PrinterTest extends TestCase {
	public function testPrintAll() {
		$printer = $this->getMockBuilder(Printer::class)
			->onlyMethods([ 'printNext', 'doPostProcessing' ])
			->setConstructorArgs([ new Formatter(), $this->createStub(Parser::class) ])
			->getMock();

		$printer->expects($this->exactly(2))
			->method('printNext')
			->willReturnOnConsecutiveCalls(true, false);
		$printer->expects($this->once())
			->method('doPostProcessing')
			->with(array('foo' => 'bar'));

		$printer->setParameter('foo', 'bar');
		$printer->printAll();
	}

	public function testDoPostProcessing() {
		$processor = $this->createPartialMock(PostProcessor::class, array('setParameter', 'execute'));
		$processor->expects($this->once())
			->method('setParameter')
			->with('foo', 'bar');
		$processor->expects($this->once())
			->method('execute');

		$formatter = $this->createPartialMock(Formatter::class, array('getPostProcessor'));
		$formatter->expects($this->once())
			->method('getPostProcessor')
			->willReturn($processor);

		$printer = new Printer($formatter, $this->createStub(Parser::class));
		$printer->doPostProcessing(array('foo' => 'bar'));
	}

	public function testPrintEvent() {
		$event = $this->createStub(Event::class);

		$formatter = $this->createPartialMock(Formatter::class, array('beforeEvent', 'formatEvent', 'afterEvent', 'beforeChunk', 'afterChunk'));
		$formatter->expects($this->once())
			->method('beforeChunk')
			->with($event);
		$formatter->expects($this->once())
			->method('beforeEvent');
		$formatter->expects($this->once())
			->method('formatEvent')
			->with($event);
		$formatter->expects($this->once())
			->method('afterEvent');
		$formatter->expects($this->once())
			->method('afterChunk')
			->with($event);

		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->once())
			->method('parse')
			->willReturn($event);

		(new Printer($formatter, $parser))->printNext();
	}

	public function testPrintDelta() {
		$delta = new Delta(100);

		$formatter = $this->createPartialMock(Formatter::class, array('beforeDelta', 'formatDelta', 'afterDelta', 'beforeChunk', 'afterChunk'));
		$formatter->expects($this->once())
			->method('beforeChunk')
			->with($delta);
		$formatter->expects($this->once())
			->method('beforeDelta');
		$formatter->expects($this->once())
			->method('formatDelta')
			->with($delta);
		$formatter->expects($this->once())
			->method('afterDelta');
		$formatter->expects($this->once())
			->method('afterChunk')
			->with($delta);

		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->once())
			->method('parse')
			->willReturn($delta);

		(new Printer($formatter, $parser))->printNext();
	}

	public function testPrintTrackHeaderWithSizeGreaterThanZero() {
		$trackHeader = $this->createPartialMock(TrackHeader::class, array('getSize'));
		$trackHeader->expects($this->once())
			->method('getSize')
			->willReturn(10);

		$formatter = $this->createPartialMock(Formatter::class, array('beforeChunk', 'afterChunk', 'afterTrack', 'beforeTrack', 'beforeTrackHeader', 'formatTrackHeader', 'afterTrackHeader'));
		$formatter->expects($this->once())
			->method('beforeChunk')
			->with($trackHeader);
		$formatter->expects($this->once())
			->method('afterTrack');
		$formatter->expects($this->once())
			->method('beforeTrack');
		$formatter->expects($this->once())
			->method('beforeTrackHeader');
		$formatter->expects($this->once())
			->method('formatTrackHeader')
			->with($trackHeader);
		$formatter->expects($this->once())
			->method('afterTrackHeader');
		$formatter->expects($this->once())
			->method('afterChunk')
			->with($trackHeader);

		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->once())
			->method('parse')
			->willReturn($trackHeader);

		$printer = $this->getMockBuilder(Printer::class)
			->onlyMethods([ 'isParsingTrack' ])
			->setConstructorArgs([ $formatter, $parser ])
			->getMock();
		$printer->expects($this->once())
			->method('isParsingTrack')
			->willReturn(true);

		$printer->printNext();
	}

	public function testPrintTrackHeaderWithSizeEqualToZero() {
		$trackHeader = $this->createPartialMock(TrackHeader::class, array('getSize'));
		$trackHeader->expects($this->once())
			->method('getSize')
			->willReturn(0);

		$formatter = $this->createPartialMock(Formatter::class, array('beforeChunk', 'afterChunk', 'afterTrack', 'beforeTrack', 'beforeTrackHeader', 'formatTrackHeader', 'afterTrackHeader'));
		$formatter->expects($this->once())
			->method('beforeChunk')
			->with($trackHeader);
		$formatter->expects($this->never())
			->method('afterTrack');
		$formatter->expects($this->once())
			->method('beforeTrack');
		$formatter->expects($this->once())
			->method('beforeTrackHeader');
		$formatter->expects($this->once())
			->method('formatTrackHeader')
			->with($trackHeader);
		$formatter->expects($this->once())
			->method('afterTrackHeader');
		$formatter->expects($this->once())
			->method('afterChunk')
			->with($trackHeader);

		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->once())
			->method('parse')
			->willReturn($trackHeader);

		$printer = new Printer($formatter, $parser);
		$printer->printNext();
		$this->assertFalse($printer->isParsingTrack());
	}

	public function testPrintFileHeader() {
		$fileHeader = $this->createStub(FileHeader::class);

		$formatter = $this->createPartialMock(Formatter::class, array('beforeChunk', 'afterChunk', 'beforeFile', 'beforeFileHeader', 'formatFileHeader', 'afterFileHeader'));
		$formatter->expects($this->once())
			->method('beforeChunk')
			->with($fileHeader);
		$formatter->expects($this->once())
			->method('beforeFile');
		$formatter->expects($this->once())
			->method('beforeFileHeader');
		$formatter->expects($this->once())
			->method('formatFileHeader')
			->with($fileHeader);
		$formatter->expects($this->once())
			->method('afterFileHeader');
		$formatter->expects($this->once())
			->method('afterChunk')
			->with($fileHeader);


		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->once())
			->method('parse')
			->willReturn($fileHeader);

		(new Printer($formatter, $parser))->printNext();
	}

	public function testPrintEofWhileNotParsingTrack() {
		$formatter = $this->createPartialMock(Formatter::class, array('beforeChunk', 'afterChunk', 'afterTrack', 'afterFile'));
		$formatter->expects($this->never())
			->method('beforeChunk');
		$formatter->expects($this->never())
			->method('afterChunk');
		$formatter->expects($this->never())
			->method('afterTrack');
		$formatter->expects($this->once())
			->method('afterFile');

		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->once())
			->method('parse')
			->willReturn(null);

		$printer = new Printer($formatter, $parser);
		$printer->printNext();
		$this->assertFalse($printer->isParsingTrack());
	}

	public function testPrintEofWhileParsingTrack() {
		$formatter = $this->createPartialMock(Formatter::class, array('beforeChunk', 'afterChunk', 'afterTrack', 'afterFile'));
		$formatter->expects($this->never())
			->method('beforeChunk');
		$formatter->expects($this->never())
			->method('afterChunk');
		$formatter->expects($this->once())
			->method('afterTrack');
		$formatter->expects($this->once())
			->method('afterFile');

		$parser = $this->createPartialMock(Parser::class, array('parse'));
		$parser->expects($this->once())
			->method('parse')
			->willReturn(null);

		$printer = $this->getMockBuilder(Printer::class)
			->onlyMethods([ 'isParsingTrack' ])
			->setConstructorArgs([ $formatter, $parser ])
			->getMock();
		$printer->expects($this->once())
			->method('isParsingTrack')
			->willReturn(true);

		$printer->printNext();
	}
}
