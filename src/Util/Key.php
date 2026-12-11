<?php

/**
 * @package    Midi
 * @subpackage Util
 * @copyright  2009 Tommy Montgomery
 */

namespace Tmont\Midi\Util;

use InvalidArgumentException;

/**
 * Collection of constants representing the most common
 * key signatures
 *
 * @package    Midi
 * @subpackage Util
 */
final class Key {
	/**
	 * 0 flats, 0 sharps
	 */
	const CMajor = '0|0';

	/**
	 * 1 sharp
	 */
	const GMajor = '1|0';
	/**
	 * 2 sharps
	 */
	const DMajor = '2|0';
	/**
	 * 3 sharps
	 */
	const AMajor = '3|0';
	/**
	 * 4 sharps
	 */
	const EMajor = '4|0';
	/**
	 * 5 sharps
	 */
	const BMajor = '5|0';
	/**
	 * 6 sharps
	 */
	const FSharpMajor = '6|0';
	/**
	 * 7 sharps
	 */
	const CSharpMajor = '7|0';

	/**
	 * 1 flat
	 */
	const FMajor = '255|0';
	/**
	 * 2 flats
	 */
	const BFlatMajor = '254|0';
	/**
	 * 3 flats
	 */
	const EFlatMajor = '253|0';
	/**
	 * 4 flats
	 */
	const AFlatMajor = '252|0';
	/**
	 * 5 flats
	 */
	const DFlatMajor = '251|0';
	/**
	 * 6 flats
	 */
	const GFlatMajor = '250|0';
	/**
	 * 7 flats
	 */
	const CFlatMajor = '249|0';

	/**
	 * 0 sharps, 0 flats
	 */
	const AMinor = '0|1';

	/**
	 * 1 sharp
	 */
	const EMinor = '1|1';
	/**
	 * 2 sharps
	 */
	const BMinor = '2|1';
	/**
	 * 3 sharps
	 */
	const FSharpMinor = '3|1';
	/**
	 * 4 sharps
	 */
	const CSharpMinor = '4|1';
	/**
	 * 5 sharps
	 */
	const GSharpMinor = '5|1';
	/**
	 * 6 sharps
	 */
	const DSharpMinor = '6|1';
	/**
	 * 7 sharps
	 */
	const ASharpMinor = '7|1';

	/**
	 * 1 flat
	 */
	const DMinor = '249|1';
	/**
	 * 2 flats
	 */
	const GMinor = '250|1';
	/**
	 * 3 flats
	 */
	const CMinor = '251|1';
	/**
	 * 4 flats
	 */
	const FMinor = '252|1';
	/**
	 * 5 flats
	 */
	const BFlatMinor = '253|1';
	/**
	 * 6 flats
	 */
	const EFlatMinor = '254|1';
	/**
	 * 7 flats
	 */
	const AFlatMinor = '255|1';

	private static array $keyMap = array(
		self::CMajor => 'C Major',
		self::GMajor => 'G Major',
		self::DMajor => 'D Major',
		self::AMajor => 'A Major',
		self::EMajor => 'E Major',
		self::BMajor => 'B Major',
		self::FSharpMajor => 'F# Major',
		self::CSharpMajor => 'C# Major',

		self::FMajor => 'F Major',
		self::BFlatMajor => 'Bb Major',
		self::EFlatMajor => 'Eb Major',
		self::AFlatMajor => 'Ab Major',
		self::DFlatMajor => 'Db Major',
		self::GFlatMajor => 'Gb Major',
		self::CFlatMajor => 'Cb Major',

		self::AMinor => 'A Minor',
		self::EMinor => 'E Minor',
		self::BMinor => 'B Minor',
		self::FSharpMinor => 'F# Minor',
		self::CSharpMinor => 'C# Minor',
		self::GSharpMinor => 'G# Minor',
		self::DSharpMinor => 'D# Minor',
		self::ASharpMinor => 'A# Minor',

		self::DMinor => 'D Minor',
		self::GMinor => 'G Minor',
		self::CMinor => 'C Minor',
		self::FMinor => 'F Minor',
		self::BFlatMinor => 'Bb Minor',
		self::EFlatMinor => 'Eb Minor',
		self::AFlatMinor => 'Ab Minor'
	);

	/**
	 * Gets the friendly name of the key signature
	 *
	 * @param int $accidentals <kbd>0 + # of sharps</kbd> or <kbd>256 - #</kbd> of flats
	 * @param int $mode <kbd>0</kbd> for major, <kbd>1</kbd> for minor
	 * @return string
	 * @throws InvalidArgumentException
	 */
	public static function getKeySignature(int $accidentals, int $mode): string {
		if (!isset(self::$keyMap[$accidentals . '|' . $mode])) {
			throw new \InvalidArgumentException('Invalid key signature');
		}

		return self::$keyMap[$accidentals . '|' . $mode];
	}
}
