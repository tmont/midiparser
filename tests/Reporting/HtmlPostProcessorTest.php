<?php

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;
use SplTempFileObject;
use Tmont\Midi\Reporting\HtmlPostProcessor;

class HtmlPostProcessorTest extends TestCase {
	private ?HtmlPostProcessor $obj;

	public function setUp(): void {
		$this->obj = new HtmlPostProcessor();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testCreateFileObject() {
		$file = dirname(__DIR__) . '/data/file.txt';
		$this->assertInstanceOf('SplFileObject', $this->obj->createFileObject($file));
	}

	#[DoesNotPerformAssertions]
	public function testSetParameter() {
		$this->obj->setParameter('multi_file', false);
	}

	public function testExecute() {
		$dir = dirname(__DIR__, 2) . '/src/Reporting/_html';
		$this->assertFileExists($dir . '/midiparser.js');
		$this->assertFileExists($dir . '/midiparser-multi.js');
		$this->assertFileExists($dir . '/midiparser.css');
		$this->assertFileExists($dir . '/row.png');
		$this->assertFileExists($dir . '/arrow_left.png');
		$this->assertFileExists($dir . '/arrow_right.png');
		$this->assertFileExists($dir . '/loading.gif');

		$file = $this->getMockBuilder(SplTempFileObject::class)
			->onlyMethods([ 'fwrite' ])
			->getMock();
		$file->expects($this->once())
			->method('fwrite');

		$this->obj = $this->createPartialMock(HtmlPostProcessor::class, array('copyFile', 'createFileObject'));
		$this->obj->expects($this->exactly(5))
			->method('copyFile');
		$this->obj->expects($this->once())
			->method('createFileObject')
			->willReturn($file);

		$this->obj->execute();
	}
}
