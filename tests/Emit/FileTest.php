<?php

namespace Tmont\Midi\Tests\Emit;

use PhpUnit\Framework\TestCase;
use SplFileObject;
use SplTempFileObject;
use Tmont\Midi\Emit\File;
use Tmont\Midi\Emit\Track;
use Tmont\Midi\FileHeader;
use Tmont\Midi\MidiException;
use Tmont\Midi\Util\Timer;

class FileTest extends TestCase {

	private ?File $obj;

	protected function setUp(): void {
		$this->obj = new File(240);
	}

	protected function tearDown(): void {
		$this->obj = null;
	}

	public function testGetDataForFormat0() {
		$track = $this->createPartialMock(Track::class, array('getData'));
		$track->expects($this->once())
			->method('getData')
			->willReturn('track data');

		$fileHeader = $this->createPartialMock(FileHeader::class, array('toBinary'));
		$fileHeader->expects($this->once())
			->method('toBinary')
			->willReturn('file header|');

		$this->obj = $this->getMockBuilder(File::class)
			->onlyMethods(['createFileHeader'])
			->setConstructorArgs([ 240 ])
			->getMock();
		$this->obj->expects($this->once())
			->method('createFileHeader')
			->with(0, 1, 240)
			->willReturn($fileHeader);

		$this->obj->addTrack($track);

		$this->assertEquals('file header|track data', $this->obj->getData());
	}

	public function testGetDataForFormat1() {
		$track1 = $this->createPartialMock(Track::class, array('getData'));
		$track1->expects($this->once())
			->method('getData')
			->willReturn('track 1 data|');

		$track2 = $this->createPartialMock(Track::class, array('getData'));
		$track2->expects($this->once())
			->method('getData')
			->willReturn('track 2 data');

		$fileHeader = $this->createPartialMock(FileHeader::class, array('toBinary'));
		$fileHeader->expects($this->once())
			->method('toBinary')
			->willReturn('file header|');

		$this->obj = $this->getMockBuilder(File::class)
			->onlyMethods([ 'createFileHeader' ])
			->setConstructorArgs([ 240 ])
			->getMock();
		$this->obj->expects($this->once())
			->method('createFileHeader')
			->with(1, 2, 240)
			->willReturn($fileHeader);

		$this->obj->addTrack($track1);
		$this->obj->addTrack($track2);

		$this->assertEquals('file header|track 1 data|track 2 data', $this->obj->getData());
	}

	public function testGetDataWithZeroTracks() {
		$this->expectException(MidiException::class);
		$this->expectExceptionMessageIs('No tracks have been added');
		$this->obj->getData();
	}

	public function testGetDataForFormat0AndMultipleTracks() {
		$this->obj = new File(240, 0);
		$this->obj->addTrack(new Track());
		$this->obj->addTrack(new Track());

		$this->expectException(MidiException::class);
		$this->expectExceptionMessageIs('Cannot have multiple tracks in MIDI format 0');
		$this->obj->getData();
	}

	public function testCreateFileObject() {
		$file = dirname(__DIR__) . '/data/file.txt';
		$this->assertInstanceOf(SplFileObject::class, $this->obj->createFileObject($file));
	}

	public function testCreateFileHeader() {
		$this->assertInstanceOf(FileHeader::class, $this->obj->createFileHeader(0, 1, 240));
	}

	public function testSave() {
		$file = $this->getMockBuilder(SplTempFileObject::class)
			->enableOriginalConstructor()
			->onlyMethods([ 'fwrite' ])
			->getMock();
		$file->expects($this->once())
			->method('fwrite')
			->with('foofy', 5);

		$this->obj = $this->getMockBuilder(File::class)
			->disableOriginalConstructor()
			->onlyMethods([ 'createFileObject', 'getData' ])
			->getMock();
		$this->obj->expects($this->once())
			->method('createFileObject')
			->with('some kind of file')
			->willReturn($file);
		$this->obj->expects($this->once())
			->method('getData')
			->willReturn('foofy');

		$this->assertEquals(5, $this->obj->save('some kind of file'));
	}

	public function testGetTimer() {
		$timer = $this->obj->getTimer();
		$this->assertInstanceOf(Timer::class, $timer);
		$this->assertEquals(240, $timer->getTimeDivision());
	}
}
