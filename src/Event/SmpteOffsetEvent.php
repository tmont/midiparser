<?php

/**
 * @package    Midi
 * @subpackage Event
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Event;

use InvalidArgumentException;

/**
 * @package    Midi
 * @subpackage Event
 */
class SmpteOffsetEvent extends MetaEvent {

	/**
	 * @param int $frameRate Valid values: 0 (24fps), 1 (25fps), 2 (30fps drop frame), 3 (30fps)
	 * @param int $hour Valid values: 0-23
	 * @param int $min Valid values: 0-59
	 * @param int $second Valid values: 0-59
	 * @param int $frame Valid values: 0-59
	 * @param int $subframe Valid values: 0-99
	 */
	public function __construct(int $frameRate, int $hour, int $min, int $second, int $frame, int $subframe) {
		parent::__construct(array(($frameRate << 5) | $hour, $min, $second, $frame, $subframe));
	}

	/**
	 * @uses  SmpteOffsetEvent::getFrameRateDescription()
	 */
	public function getParamDescription(): string {
		$frameRate = self::getFrameRateDescription(($this->data[0] >> 5) & 0xFF);
		$hour = $this->data[0] & 0x1F;
		$minute = $this->data[1];
		$second = $this->data[2];
		$frame = $this->data[3];
		$subFrame = $this->data[4];

		return $hour . 'h ' . $minute . 'm ' . $second . 's ' . $frame . '.' . $subFrame . 'f @ ' . $frameRate;
	}

	/**
	 * Gets the user-friendly description of the different
	 * frame rate types
	 *
	 * @param int $frameRate Valid values: 0-3
	 * @throws InvalidArgumentException
	 */
	public static function getFrameRateDescription(int $frameRate): string {
		switch ($frameRate) {
			case 0:
				return '24fps';
			case 1:
				return '25fps';
			case 2:
				return '30fps (drop frame)';
			case 3:
				return '30fps';
			default:
				throw new InvalidArgumentException('Invalid frame rate');
		}
	}

	/**
	 * @uses  MetaEventType::SMPTE_OFFSET
	 */
	public function getSubtype(): int {
		return MetaEventType::SMPTE_OFFSET;
	}
}
