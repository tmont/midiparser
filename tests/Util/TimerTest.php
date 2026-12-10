<?php

namespace Tmont\Midi\Tests\Util;

use DomainException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tmont\Midi\Util\Timer;

class TimerTest extends TestCase {
	private ?Timer $obj;

	public function setUp(): void {
		$this->obj = new Timer(240);
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testSixtyFourthNote() {
		$this->assertEquals(15, $this->obj->sixtyFourthNote());
	}

	public function testThirtySecondNote() {
		$this->assertEquals(30, $this->obj->thirtySecondNote());
	}

	public function testSixteenthNote() {
		$this->assertEquals(60, $this->obj->sixteenthNote());
	}

	public function testEighthNote() {
		$this->assertEquals(120, $this->obj->eighthNote());
	}

	public function testQuarterNote() {
		$this->assertEquals(240, $this->obj->quarterNote());
	}

	public function testHalfNote() {
		$this->assertEquals(480, $this->obj->halfNote());
	}

	public function testWholeNote() {
		$this->assertEquals(960, $this->obj->wholeNote());
	}

	public function testDot() {
		$this->assertEquals(150, $this->obj->dot(100));
	}

	public function testStocatto() {
		$this->assertEquals(74, $this->obj->stoccato(99));
	}

	public function testUnstocatto() {
		$this->assertEquals(25, $this->obj->unstoccato(99));
	}

	public function testTriplet() {
		$this->assertEquals(33, $this->obj->triplet(100));
		$this->assertEquals(33, $this->obj->triplet(100));
		$this->assertEquals(34, $this->obj->triplet(100));
	}

	public function testGetTimeDivision() {
		$this->assertEquals(240, $this->obj->getTimeDivision());
	}

	public function testConstructorThrowsInvalidArgumentException() {
		$this->expectException(InvalidArgumentException::class);
		new Timer('foo');
	}

	public function testConstructorThrowsDomainException() {
		$this->expectException(DomainException::class);
		new Timer(0);
	}

	public function testResolveTripletThrowsRuntimeException() {
		$this->expectException(RuntimeException::class);
		$this->obj->resolveTriplet(100);
	}
}
