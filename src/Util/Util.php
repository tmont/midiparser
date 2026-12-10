<?php

/**
 * \Tmont\Midi\Util\Util
 *
 * @package    Midi
 * @subpackage Util
 * @copyright  � 2009 Tommy Montgomery <http://phpmidiparser.com/>
 * @since      1.0
 */

namespace Tmont\Midi\Util;

use ReflectionFunction;

/**
 * Contains static utility methods
 *
 * @package    Midi
 * @subpackage Util
 * @since      1.0
 */
class Util {

	private static $packer = null;

	//@codeCoverageIgnoreStart

	/**
	 * Constructor
	 *
	 * @since 1.0
	 * @ignore
	 */
	private function __construct() {
	}
	//@codeCoverageIgnoreEnd

	/**
	 * Unpacks a binary string into an array
	 *
	 * @param binary $byteSequence
	 * @param string $limit An integer or "*"
	 * @return array A zero-indexed array
	 * @since 1.0
	 *
	 */
	public static function unpack($byteSequence, $limit = '*') {
		return array_values(unpack('C' . $limit, $byteSequence));
	}

	/**
	 * Packs 8-bit integers into a binary string, ignoring null values
	 *
	 * @param int $ascii,... 8-bit unsigned integer
	 * @return binary
	 * @since 1.0
	 *
	 */
	public static function pack($ascii) {
		if (self::$packer === null) {
			self::$packer = new ReflectionFunction('pack');
		}

		$args = array_filter(func_get_args(), function ($value) {
			return $value !== null;
		});
		array_unshift($args, 'C*');
		return self::$packer->invokeArgs($args);
	}

	/**
	 * Gets the number of MIDI clock ticks for the given
	 * delta binary sequence
	 *
	 * @param string $byteSequence Delta byte sequence in binary
	 * @return int The number of ticks
	 * @todo  Support unsigned integers (maybe?)
	 *
	 * @since 1.0
	 * @uses  unpack()
	 */
	public static function getTicksFromDeltaByteSequence($byteSequence) {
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
	 * @return string A binary string
	 * @since 1.0
	 * @uses  pack()
	 *
	 */
	public static function getDeltaByteSequence($ticks) {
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
	 * @param binary $byteSequence
	 * @return array Each element is a hex string
	 * @uses  unpack()
	 *
	 * @since 1.0
	 * @uses  binaryToHexCallback()
	 */
	public static function binaryToHex($byteSequence) {
		return array_map('Tmont\Midi\Util\Util::binaryToHexCallback', self::unpack($byteSequence));
	}

	/**
	 * array_map() callback from {@link binaryToHex()}
	 *
	 * @param mixed $value
	 * @return string
	 * @since 1.0
	 * @see   binaryToHex()
	 *
	 */
	private static function binaryToHexCallback($value) {
		return str_pad(strtoupper(dechex($value)), 2, '0', STR_PAD_LEFT);
	}

}

?>
