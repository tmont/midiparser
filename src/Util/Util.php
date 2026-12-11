<?php

/**
 * @package    Midi
 * @subpackage Util
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Util;

use ReflectionFunction;

/**
 * Contains static utility methods
 *
 * @package    Midi
 * @subpackage Util
 */
class Util {
	private static ?ReflectionFunction $packer = null;

	//@codeCoverageIgnoreStart
	/** @ignore */
	private function __construct() {}
	//@codeCoverageIgnoreEnd

	/**
	 * Unpacks a binary string into an array
	 *
	 * @param string|int $limit An integer or "*"
	 * @return int[] A zero-indexed array
	 */
	public static function unpack(string $byteSequence, string|int $limit = '*'): array {
		return array_values(unpack('C' . $limit, $byteSequence));
	}

	/**
	 * Packs 8-bit integers into a binary string, ignoring null values
	 *
	 * @param ?int[] $ascii 8-bit unsigned integer, nulls will be filtered out
	 */
	public static function pack(?int ...$ascii): string {
		if (self::$packer === null) {
			self::$packer = new ReflectionFunction('pack');
		}

		$args = array_filter($ascii, fn($value) => $value !== null);
		array_unshift($args, 'C*');
		return self::$packer->invokeArgs($args);
	}

	/**
	 * Gets the number of MIDI clock ticks for the given
	 * delta binary sequence
	 *
	 * @param string $byteSequence Delta byte sequence in binary
	 * @return int The number of ticks
	 *
	 * @uses  Util::unpack()
	 */
	public static function getTicksFromDeltaByteSequence(string $byteSequence): int {
		$bytes = array_reverse(self::unpack($byteSequence));
		$ticks = 0;
		$shift = 0;
		foreach ($bytes as $byte) {
			$ticks |= ($byte & 0x7F) << $shift;
			$shift += 7;
		}

		return $ticks;
	}

	/**
	 * Gets the byte sequence for the given delta value
	 *
	 * @param int $ticks The delta value
	 * @uses  Util::pack()
	 *
	 */
	public static function getDeltaByteSequence(int $ticks): string {
		$byteSequence[] = self::pack($ticks & 0x7F);
		$ticks >>= 7;

		while ($ticks > 0) {
			$byteSequence[] = self::pack(($ticks & 0x7F) | 0x80);
			$ticks >>= 7;
		}

		return implode('', array_reverse($byteSequence));
	}

	/**
	 * Converts a binary (e.g. packed) byte sequence into a hexadecimal string
	 *
	 * @param string $byteSequence
	 * @return string[] Array of zero-padded hex strings
	 * @uses  Util::unpack()
	 */
	public static function binaryToHex(string $byteSequence): array {
		return array_map(
			fn ($value) => str_pad(strtoupper(dechex($value)), 2, '0', STR_PAD_LEFT),
			self::unpack($byteSequence),
		);
	}
}
