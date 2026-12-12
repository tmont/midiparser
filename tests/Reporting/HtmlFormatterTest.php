<?php

/** @noinspection HtmlDeprecatedTag,XmlDeprecatedElement,HtmlUnknownTarget,HtmlDeprecatedAttribute,HttpUrlsUsage */

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\TestCase;
use Tmont\Midi\Chunk;
use Tmont\Midi\Delta;
use Tmont\Midi\Event;
use Tmont\Midi\Event\ChannelEvent;
use Tmont\Midi\Event\MetaEvent;
use Tmont\Midi\FileHeader;
use Tmont\Midi\Reporting\HtmlFormatter;
use Tmont\Midi\Reporting\HtmlPostProcessor;
use Tmont\Midi\TrackHeader;

class HtmlFormatterTest extends TestCase {
	private ?HtmlFormatter $obj;
    private static ?string $expectedVersion = null;

    public function setUp(): void {
        if (!self::$expectedVersion) {
            $json = json_decode(file_get_contents(realpath(__DIR__ . '/../../composer.json')), true);
            self::$expectedVersion = $json['version'] ?? null;
        }

		$this->obj = new HtmlFormatter();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testFormatOffset() {
		$this->assertEquals('<td><tt>0x00000064</tt></td>', $this->obj->formatOffset(100));
	}

	public function testBeforeFile() {
		$expected = <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
	<head>
		<title>MIDI Parse Results</title>
		<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
		<link type="text/css" href="./midiparser.css" rel="stylesheet"/>
		<script type="text/javascript" src="./midiparser.js"></script>
	</head>

	<body>
		
		<div id="wrapper">
			<div id="nav">
				<div class="nav" id="nav-previous" title="previous track"></div>
				<div class="nav" id="nav-next" title="next track"></div>
			</div>
			<div id="content">
				<table id="parse-results">

HTML;
		$this->assertEquals($expected, $this->obj->beforeFile());
	}

	public function testBeforeFileWithMultiFile() {
		$expected = <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
	<head>
		<title>MIDI Parse Results</title>
		<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
		<link type="text/css" href="./midiparser.css" rel="stylesheet"/>
		<script type="text/javascript" src="./midiparser.js"></script>
	</head>

	<body>
		<div id="page"> </div>
		<div id="wrapper">
			<div id="nav">
				<div class="nav" id="nav-previous" title="previous page"></div>
				<div class="nav" id="nav-next" title="next page"></div>
			</div>
			<div id="content">
				<table id="parse-results">

HTML;
		$this->obj = new HtmlFormatter();
		$this->obj->setMultiFile(true);
		$this->assertEquals($expected, $this->obj->beforeFile());
	}

	public function testBeforeChunkWithChannelEvent() {
		$chunk = $this->createStub(ChannelEvent::class);
		$this->assertEquals('', $this->obj->beforeChunk($chunk));
	}

	public function testBeforeChunkWithMetaEvent() {
		$chunk = $this->createStub(MetaEvent::class);
		$this->assertEquals('', $this->obj->beforeChunk($chunk));
	}

	public function testBeforeChunkWithDelta() {
		$chunk = $this->createStub(Delta::class);
		$this->assertEquals('', $this->obj->beforeChunk($chunk));
	}

	public function testBeforeChunkWithTrackHeader() {
		$this->obj = $this->createPartialMock(HtmlFormatter::class, array('formatOffset'));
		$this->obj->expects($this->once())
			->method('formatOffset')
			->willReturn('foo');

		$chunk = $this->createPartialMock(TrackHeader::class, array('getLength', 'toBinary'));
		$chunk->expects($this->once())
			->method('toBinary')
			->willReturn(pack('C', 0x64));
		$chunk->expects($this->once())
			->method('getLength')
			->willReturn(1);

		$this->assertEquals('<tr class="header">foo<td><tt>64</tt></td>', $this->obj->beforeChunk($chunk));
	}

	public function testBeforeChunkWithFileHeader() {
		$this->obj = $this->createPartialMock(HtmlFormatter::class, array('formatOffset'));
		$this->obj->expects($this->once())
			->method('formatOffset')
			->willReturn('foo');

		$chunk = $this->createPartialMock(FileHeader::class, array('getLength', 'toBinary'));
		$chunk->expects($this->once())
			->method('toBinary')
			->willReturn(pack('C', 0x64));
		$chunk->expects($this->once())
			->method('getLength')
			->willReturn(1);

		$this->assertEquals('<tr class="header">foo<td><tt>64</tt></td>', $this->obj->beforeChunk($chunk));
	}

	public function testAfterChunk() {
		$chunk = $this->createStub(Chunk::class);
		$this->assertEquals('</tr>', $this->obj->afterChunk($chunk));
	}

	public function testBeforeFileHeader() {
		$chunk = $this->createStub(FileHeader::class);
		$this->assertEquals("\t\t\t\t\t<tbody>\n", $this->obj->beforeFileHeader($chunk));
	}

	public function testFormatFileHeader() {
		$chunk = $this->createPartialMock(FileHeader::class, array('getData'));
		$chunk->expects($this->once())
			->method('getData')
			->willReturn(array('foo', 'bar', 'baz'));

		$this->assertEquals(
			'<td><a name="file-header"></a>MIDI file format: foo, # of tracks: bar, Time division: baz</td>',
			$this->obj->formatFileHeader($chunk)
		);
	}

	public function testAfterFileHeader() {
		$chunk = $this->createStub(FileHeader::class);
		$this->assertEquals("\t\t\t\t\t</tbody>\n", $this->obj->afterFileHeader($chunk));
	}

	public function testBeforeTrack() {
		$html = <<<HTML
					<tbody>
						<tr class="trackheader">
							<td colspan="3">
								<a class="track" id="track1" name="track1"></a>
								Track 1
							</td>
						</tr>
					</tbody>
					<tbody>

HTML;

		$this->assertEquals($html, $this->obj->beforeTrack());
	}

	public function testFormatTrackHeader() {
		$chunk = $this->createPartialMock(TrackHeader::class, array('getData'));
		$chunk->expects($this->once())
			->method('getData')
			->willReturn(array(10));

		$this->assertEquals(
			'<td>Track size: 10 bytes</td>',
			$this->obj->formatTrackHeader($chunk)
		);
	}

	public function testBeforeEventWithNoDelta() {
		$chunk = $this->createStub(Event::class);
		$this->assertEquals('', $this->obj->beforeEvent($chunk));
	}

	private function setUpAndVerifyDetailForBeforeEvent(): void {
		$this->obj = $this->createPartialMock(HtmlFormatter::class, array('formatOffset'));
		$this->obj->expects($this->once())
			->method('formatOffset')
			->willReturn('foo');

		$delta = $this->createPartialMock(Delta::class, array('getData', 'toBinary', 'getLength'));
		$delta->expects($this->once())
			->method('toBinary')
			->willReturn(pack('C2', 0x81, 0x7F));
		$delta->expects($this->once())
			->method('getLength')
			->willReturn(2);

		$this->assertEquals('', $this->obj->beforeChunk($delta));
	}

	public function testBeforeEventWithChannelEvent() {
		$this->setUpAndVerifyDetailForBeforeEvent();

		$event = $this->createPartialMock(ChannelEvent::class, array('getType', 'getParamDescription', 'toBinary', 'getLength'));
		$event->expects($this->once())
			->method('toBinary')
			->willReturn(pack('C8', 0x80, 0x40, 0x00, 0x00, 0x00, 0x90, 0x87, 0xA9));
		$event->expects($this->once())
			->method('getLength')
			->willReturn(2);

		$expected = '<tr class="channel">foo<td><tt><span class="delta">81 7F</span> 80 40 00 00 00 90<br />87 A9</tt></td>';

		$this->assertEquals($expected, $this->obj->beforeEvent($event));
	}

	public function testBeforeEventWithMetaEvent() {
		$this->setUpAndVerifyDetailForBeforeEvent();

		$event = $this->createPartialMock(MetaEvent::class, array('getSubtype', 'getParamDescription', 'toBinary', 'getLength'));
		$event->expects($this->once())
			->method('toBinary')
			->willReturn(pack('C8', 0x80, 0x40, 0x00, 0x00, 0x00, 0x90, 0x87, 0xA9));
		$event->expects($this->once())
			->method('getLength')
			->willReturn(2);

		$expected = '<tr class="meta">foo<td><tt><span class="delta">81 7F</span> 80 40 00 00 00 90<br />87 A9</tt></td>';

		$this->assertEquals($expected, $this->obj->beforeEvent($event));
	}

	public function testFormatEventWithNoDelta() {
		$chunk = $this->createStub(Event::class);
		$this->assertEquals('', $this->obj->formatEvent($chunk));
	}

	public function testFormatEvent() {
		$delta = $this->createPartialMock(Delta::class, array('getData'));
		$delta->expects($this->once())
			->method('getData')
			->willReturn(array(10));

		$this->assertEquals('', $this->obj->beforeChunk($delta));

		$chunk = $this->createPartialMock(Event::class, array('getData', '__toString', 'getType', 'toBinary', 'getLength'));
		$chunk->expects($this->once())
			->method('__toString')
			->willReturn('foo');

		$this->assertEquals(
			'<td><span class="delta">[10 ticks]</span> foo</td>',
			$this->obj->formatEvent($chunk)
		);
	}

	public function testAfterTrack() {
		$this->assertEquals("\t\t\t\t\t</tbody>\n", $this->obj->afterTrack());
	}

	public function testAfterFile() {
        $expectedVersion = preg_quote(self::$expectedVersion);
		$date = date('M j, Y');
		$expected = <<<HTML
				</table>
			</div>

			<div id="footer">
				<p>
					Generated by <a title="PHP MIDI Parser {$expectedVersion}" href="https://phpmidiparser.com/">PHP MIDI Parser {$expectedVersion}</a> in 10 seconds on $date \d\d?:\d\d:\d\d [AP]M
					<br />
					&copy; 2009 <a title="by Tommy Montgomery" href="https://tmont.com/">Tommy Montgomery</a>
				</p>
			</div>
		</div>
	</body>
</html>
HTML;

		$this->assertMatchesRegularExpression("@$expected@", $this->obj->afterFile(10, 11));
	}

	public function testAfterFileWithMultiFile() {
        $expectedVersion = preg_quote(self::$expectedVersion);
		$date = date('M j, Y');
		$expected = <<<HTML
				</table>
			</div>

			<div id="footer">
				<p>
					Generated by <a title="PHP MIDI Parser {$expectedVersion}" href="https://phpmidiparser.com/">PHP MIDI Parser {$expectedVersion}</a> on $date \d\d?:\d\d:\d\d [AP]M
					<br />
					&copy; 2009 <a title="by Tommy Montgomery" href="https://tmont.com/">Tommy Montgomery</a>
				</p>
			</div>
		</div>
	</body>
</html>
HTML;

		$this->obj = new HtmlFormatter();
		$this->obj->setMultiFile(true);
		$this->assertMatchesRegularExpression("@$expected@", $this->obj->afterFile(10, 11));
	}

	public function testGetPostProcessor() {
		$this->assertInstanceOf(HtmlPostProcessor::class, $this->obj->getPostProcessor());
	}
}
