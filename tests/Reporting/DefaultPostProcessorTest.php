<?php

namespace Tmont\Midi\Tests\Reporting;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;
use Tmont\Midi\Reporting\DefaultPostProcessor;

class DefaultPostProcessorTest extends TestCase {
	private ?DefaultPostProcessor $obj;

	public function setUp(): void {
		$this->obj = new DefaultPostProcessor();
	}

	public function tearDown(): void {
		$this->obj = null;
	}

	public function testSetParameter() {
		$this->assertNull($this->obj->setParameter('foo', 'bar'));
	}

	#[DoesNotPerformAssertions]
	public function testExecuteDoesNothing() {
		$this->obj->execute();
	}
}
