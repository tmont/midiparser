<?php

namespace Tmont\Midi\Tests\Event;

use PHPUnit\Framework\TestCase;
use RangeException;
use Tmont\Midi\Event\MetaEventType;
use Tmont\Midi\Event\TimeSignatureEvent;

class TimeSignatureEventTest extends TestCase {
    public function testEnsureDenominatorIsPowerOf2() {
        $this->expectException(RangeException::class);
        $this->expectExceptionMessageIs('denominator must be a power of 2, got 6');
        new TimeSignatureEvent(4, 6);
    }

    public function testEnsureDenominatorIsNotZero() {
        $this->expectException(RangeException::class);
        $this->expectExceptionMessageIs('denominator must be a power of 2, got 0');
        new TimeSignatureEvent(4, 0);
    }

	public function testGetParamDescription() {
		$this->assertEquals(
			'4/4, metronome pulses every 24 clock ticks, 8 32nd notes per quarter note',
            new TimeSignatureEvent(4, 4)->getParamDescription()
		);
	}

    public function testGetParamDescriptionWithOddTime() {
        $this->assertEquals(
            '7/32, metronome pulses every 31 clock ticks, 19 32nd notes per quarter note',
            new TimeSignatureEvent(7, 32, 31, 19)->getParamDescription()
        );
    }

	public function testGetSubtype() {
		$this->assertSame(
            MetaEventType::TIME_SIGNATURE,
            new TimeSignatureEvent(4, 4)->getSubtype(),
        );
	}
}
