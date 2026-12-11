<?php

/** @noinspection PhpUnused */

/**
 * @package    Midi
 * @subpackage Util
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Util;

use InvalidArgumentException;

/**
 * Represents each MIDI note
 *
 * @package    Midi
 * @subpackage Util
 */
final class Note {
	const int CX = 0;
	const int CSharpX = 1;
	const int DX = 2;
	const int DSharpX = 3;
	const int EX = 4;
	const int FX = 5;
	const int FSharpX = 6;
	const int GX = 7;
	const int GSharpX = 8;
	const int AX = 9;
	const int ASharpX = 10;
	const int BX = 11;
	const int C0 = 12;
	const int CSharp0 = 13;
	const int D0 = 14;
	const int DSharp0 = 15;
	const int E0 = 16;
	const int F0 = 17;
	const int FSharp0 = 18;
	const int G0 = 19;
	const int GSharp0 = 20;
	const int A0 = 21;
	const int ASharp0 = 22;
	const int B0 = 23;
	const int C1 = 24;
	const int CSharp1 = 25;
	const int D1 = 26;
	const int DSharp1 = 27;
	const int E1 = 28;
	const int F1 = 29;
	const int FSharp1 = 30;
	const int G1 = 31;
	const int GSharp1 = 32;
	const int A1 = 33;
	const int ASharp1 = 34;
	const int B1 = 35;
	const int C2 = 36;
	const int CSharp2 = 37;
	const int D2 = 38;
	const int DSharp2 = 39;
	const int E2 = 40;
	const int F2 = 41;
	const int FSharp2 = 42;
	const int G2 = 43;
	const int GSharp2 = 44;
	const int A2 = 45;
	const int ASharp2 = 46;
	const int B2 = 47;
	const int C3 = 48;
	const int CSharp3 = 49;
	const int D3 = 50;
	const int DSharp3 = 51;
	const int E3 = 52;
	const int F3 = 53;
	const int FSharp3 = 54;
	const int G3 = 55;
	const int GSharp3 = 56;
	const int A3 = 57;
	const int ASharp3 = 58;
	const int B3 = 59;
	const int C4 = 60;
	const int CSharp4 = 61;
	const int D4 = 62;
	const int DSharp4 = 63;
	const int E4 = 64;
	const int F4 = 65;
	const int FSharp4 = 66;
	const int G4 = 67;
	const int GSharp4 = 68;
	const int A4 = 69;
	const int ASharp4 = 70;
	const int B4 = 71;
	const int C5 = 72;
	const int CSharp5 = 73;
	const int D5 = 74;
	const int DSharp5 = 75;
	const int E5 = 76;
	const int F5 = 77;
	const int FSharp5 = 78;
	const int G5 = 79;
	const int GSharp5 = 80;
	const int A5 = 81;
	const int ASharp5 = 82;
	const int B5 = 83;
	const int C6 = 84;
	const int CSharp6 = 85;
	const int D6 = 86;
	const int DSharp6 = 87;
	const int E6 = 88;
	const int F6 = 89;
	const int FSharp6 = 90;
	const int G6 = 91;
	const int GSharp6 = 92;
	const int A6 = 93;
	const int ASharp6 = 94;
	const int B6 = 95;
	const int C7 = 96;
	const int CSharp7 = 97;
	const int D7 = 98;
	const int DSharp7 = 99;
	const int E7 = 100;
	const int F7 = 101;
	const int FSharp7 = 102;
	const int G7 = 103;
	const int GSharp7 = 104;
	const int A7 = 105;
	const int ASharp7 = 106;
	const int B7 = 107;
	const int C8 = 108;
	const int CSharp8 = 109;
	const int D8 = 110;
	const int DSharp8 = 111;
	const int E8 = 112;
	const int F8 = 113;
	const int FSharp8 = 114;
	const int G8 = 115;
	const int GSharp8 = 116;
	const int A8 = 117;
	const int ASharp8 = 118;
	const int B8 = 119;
	const int C9 = 120;
	const int CSharp9 = 121;
	const int D9 = 122;
	const int DSharp9 = 123;
	const int E9 = 124;
	const int F9 = 125;
	const int FSharp9 = 126;
	const int G9 = 127;
	const int AcousticBassDrum = 35;
	const int BassDrum1 = 36;
	const int SideStick = 37;
	const int AcousticSnare = 38;
	const int HandClap = 39;
	const int ElectricSnare = 40;
	const int LowFloorTom = 41;
	const int ClosedHiHat = 42;
	const int HighFloorTom = 43;
	const int PedalHiHat = 44;
	const int LowTom = 45;
	const int OpenHiHat = 46;
	const int LowMidTom = 47;
	const int HiMidTom = 48;
	const int CrashCymbal1 = 49;
	const int HighTom = 50;
	const int RideCymbal1 = 51;
	const int ChineseCymbal = 52;
	const int RideBell = 53;
	const int Tambourine = 54;
	const int SplashCymbal = 55;
	const int Cowbell = 56;
	const int CrashCymbal2 = 57;
	const int Vibraslap = 58;
	const int RideCymbal2 = 59;
	const int HiBongo = 60;
	const int LowBongo = 61;
	const int MuteHiConga = 62;
	const int OpenHiConga = 63;
	const int LowConga = 64;
	const int HighTimbale = 65;
	const int LowTimbale = 66;
	const int HighAgogo = 67;
	const int LowAgogo = 68;
	const int Cabasa = 69;
	const int Maracas = 70;
	const int ShortWhistle = 71;
	const int LongWhistle = 72;
	const int ShortGuiro = 73;
	const int LongGuiro = 74;
	const int Claves = 75;
	const int HiWoodBlock = 76;
	const int LowWoodBlock = 77;
	const int MuteCuica = 78;
	const int OpenCuica = 79;
	const int MuteTriangle = 80;
	const int OpenTriangle = 81;
	const int Shaker = 82;

	/**
	 * Maps note constants to their name
	 */
	private static array $noteMap = array(
		0 => 'CX',
		1 => 'C#X',
		2 => 'DX',
		3 => 'D#X',
		4 => 'EX',
		5 => 'FX',
		6 => 'F#X',
		7 => 'GX',
		8 => 'G#X',
		9 => 'AX',
		10 => 'A#X',
		11 => 'BX',
		12 => 'C0',
		13 => 'C#0',
		14 => 'D0',
		15 => 'D#0',
		16 => 'E0',
		17 => 'F0',
		18 => 'F#0',
		19 => 'G0',
		20 => 'G#0',
		21 => 'A0',
		22 => 'A#0',
		23 => 'B0',
		24 => 'C1',
		25 => 'C#1',
		26 => 'D1',
		27 => 'D#1',
		28 => 'E1',
		29 => 'F1',
		30 => 'F#1',
		31 => 'G1',
		32 => 'G#1',
		33 => 'A1',
		34 => 'A#1',
		35 => 'B1',
		36 => 'C2',
		37 => 'C#2',
		38 => 'D2',
		39 => 'D#2',
		40 => 'E2',
		41 => 'F2',
		42 => 'F#2',
		43 => 'G2',
		44 => 'G#2',
		45 => 'A2',
		46 => 'A#2',
		47 => 'B2',
		48 => 'C3',
		49 => 'C#3',
		50 => 'D3',
		51 => 'D#3',
		52 => 'E3',
		53 => 'F3',
		54 => 'F#3',
		55 => 'G3',
		56 => 'G#3',
		57 => 'A3',
		58 => 'A#3',
		59 => 'B3',
		60 => 'C4',
		61 => 'C#4',
		62 => 'D4',
		63 => 'D#4',
		64 => 'E4',
		65 => 'F4',
		66 => 'F#4',
		67 => 'G4',
		68 => 'G#4',
		69 => 'A4',
		70 => 'A#4',
		71 => 'B4',
		72 => 'C5',
		73 => 'C#5',
		74 => 'D5',
		75 => 'D#5',
		76 => 'E5',
		77 => 'F5',
		78 => 'F#5',
		79 => 'G5',
		80 => 'G#5',
		81 => 'A5',
		82 => 'A#5',
		83 => 'B5',
		84 => 'C6',
		85 => 'C#6',
		86 => 'D6',
		87 => 'D#6',
		88 => 'E6',
		89 => 'F6',
		90 => 'F#6',
		91 => 'G6',
		92 => 'G#6',
		93 => 'A6',
		94 => 'A#6',
		95 => 'B6',
		96 => 'C7',
		97 => 'C#7',
		98 => 'D7',
		99 => 'D#7',
		100 => 'E7',
		101 => 'F7',
		102 => 'F#7',
		103 => 'G7',
		104 => 'G#7',
		105 => 'A7',
		106 => 'A#7',
		107 => 'B7',
		108 => 'C8',
		109 => 'C#8',
		110 => 'D8',
		111 => 'D#8',
		112 => 'E8',
		113 => 'F8',
		114 => 'F#8',
		115 => 'G8',
		116 => 'G#8',
		117 => 'A8',
		118 => 'A#8',
		119 => 'B8',
		120 => 'C9',
		121 => 'C#9',
		122 => 'D9',
		123 => 'D#9',
		124 => 'E9',
		125 => 'F9',
		126 => 'F#9',
		127 => 'G9',
	);

	/**
	 * Maps drum constants to their name
	 */
	public static array $drumNoteMap = array(
		35 => 'AcousticBassDrum',
		36 => 'BassDrum1',
		37 => 'SideStick',
		38 => 'AcousticSnare',
		39 => 'HandClap',
		40 => 'ElectricSnare',
		41 => 'LowFloorTom',
		42 => 'ClosedHiHat',
		43 => 'HighFloorTom',
		44 => 'PedalHiHat',
		45 => 'LowTom',
		46 => 'OpenHiHat',
		47 => 'LowMidTom',
		48 => 'HiMidTom',
		49 => 'CrashCymbal1',
		50 => 'HighTom',
		51 => 'RideCymbal1',
		52 => 'ChineseCymbal',
		53 => 'RideBell',
		54 => 'Tambourine',
		55 => 'SplashCymbal',
		56 => 'Cowbell',
		57 => 'CrashCymbal2',
		58 => 'Vibraslap',
		59 => 'RideCymbal2',
		60 => 'HiBongo',
		61 => 'LowBongo',
		62 => 'MuteHiConga',
		63 => 'OpenHiConga',
		64 => 'LowConga',
		65 => 'HighTimbale',
		66 => 'LowTimbale',
		67 => 'HighAgogo',
		68 => 'LowAgogo',
		69 => 'Cabasa',
		70 => 'Maracas',
		71 => 'ShortWhistle',
		72 => 'LongWhistle',
		73 => 'ShortGuiro',
		74 => 'LongGuiro',
		75 => 'Claves',
		76 => 'HiWoodBlock',
		77 => 'LowWoodBlock',
		78 => 'MuteCuica',
		79 => 'OpenCuica',
		80 => 'MuteTriangle',
		81 => 'OpenTriangle',
		82 => 'Shaker',
	);

	/**
	 * Gets the friendly name of the drum note
	 *
	 * @param int $note One of the Note constants
	 */
	public static function getDrumNoteName(int $note): string {
		if (!isset(self::$drumNoteMap[$note])) {
			throw new InvalidArgumentException('Invalid note name, use one of the \Tmont\Midi\Util\Note constants');
		}

		return self::$drumNoteMap[$note];
	}

	/**
	 * Gets the friendly name of the MIDI note
	 *
	 * @param int $note One of the Note constants
	 * @throws InvalidArgumentException
	 */
	public static function getNoteName(int $note): string {
		if (!isset(self::$noteMap[$note])) {
			throw new InvalidArgumentException('Invalid note name, use one of the \Tmont\Midi\Util\Note constants');
		}

		return self::$noteMap[$note];
	}
}
