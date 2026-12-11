<?php

/**
 * @package    Midi
 * @subpackage Util
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Util;

use InvalidArgumentException;

/**
 * Enumeration representing each of the 128 MIDI instruments
 *
 * @package    Midi
 * @subpackage Util
 * @copyright  © 2009 Tommy Montgomery
 */
final class Instrument {
	/**
	 * Concert Grand (MIDI instrument 0)
	 */
	const int ConcertGrand = 0;
	/**
	 * Piano (MIDI instrument 1)
	 */
	const int Piano = 1;
	/**
	 * Electric Piano (MIDI instrument 2)
	 */
	const int ElectricPiano = 2;
	/**
	 * Honky Tonk (MIDI instrument 3)
	 */
	const int HonkyTonk = 3;
	/**
	 * Fender Rhodes Electric Piano (MIDI instrument 4)
	 */
	const int FenderRhodesElectricPiano = 4;
	/**
	 * Piano with Chorus (MIDI instrument 5)
	 */
	const int PianoWithChorus = 5;
	/**
	 * Harpsichord (MIDI instrument 6)
	 */
	const int Harpsichord = 6;
	/**
	 * Hohner Clavinet D6 (MIDI instrument 7)
	 */
	const int HohnerClavinetD6 = 7;
	/**
	 * Celesta (MIDI instrument 8)
	 */
	const int Celesta = 8;
	/**
	 * Glockenspiel (MIDI instrument 9)
	 */
	const int Glockenspiel = 9;
	/**
	 * Music Box (MIDI instrument 10)
	 */
	const int MusicBox = 10;
	/**
	 * Vibraphone (MIDI instrument 11)
	 */
	const int Vibraphone = 11;
	/**
	 * Marimba (MIDI instrument 12)
	 */
	const int Marimba = 12;
	/**
	 * Xylophone (MIDI instrument 13)
	 */
	const int Xylophone = 13;
	/**
	 * Tubular Bells (MIDI instrument 14)
	 */
	const int TubularBells = 14;
	/**
	 * Dulcimer (MIDI instrument 15)
	 */
	const int Dulcimer = 15;
	/**
	 * Hammond Organ (MIDI instrument 16)
	 */
	const int HammondOrgan = 16;
	/**
	 * Percussive Organ (MIDI instrument 17)
	 */
	const int PercussiveOrgan = 17;
	/**
	 * Rock Organ (MIDI instrument 18)
	 */
	const int RockOrgan = 18;
	/**
	 * Church Organ (MIDI instrument 19)
	 */
	const int ChurchOrgan = 19;
	/**
	 * Reed Organ (MIDI instrument 20)
	 */
	const int ReedOrgan = 20;
	/**
	 * Accordion (MIDI instrument 21)
	 */
	const int Accordion = 21;
	/**
	 * Harmonica (MIDI instrument 22)
	 */
	const int Harmonica = 22;
	/**
	 * Tango Accordion (MIDI instrument 23)
	 */
	const int TangoAccordion = 23;
	/**
	 * Acoustic Guitar (nylon) (MIDI instrument 24)
	 */
	const int AcousticGuitarNylon = 24;
	/**
	 * Acoustic Guitar (steel) (MIDI instrument 25)
	 */
	const int AcousticGuitarSteel = 25;
	/**
	 * Electric Guitar (jazz) (MIDI instrument 26)
	 */
	const int ElectricGuitarJazz = 26;
	/**
	 * Electric Guitar (clean) (MIDI instrument 27)
	 */
	const int ElectricGuitarClean = 27;
	/**
	 * Electric Guitar (muted) (MIDI instrument 28)
	 */
	const int ElectricGuitarMuted = 28;
	/**
	 * Electric Guitar (overdriven) (MIDI instrument 29)
	 */
	const int ElectricGuitarOverdriven = 29;
	/**
	 * Electric Guitar (distorted) (MIDI instrument 30)
	 */
	const int ElectricGuitarDistorted = 30;
	/**
	 * Guitar Harmonics (MIDI instrument 31)
	 */
	const int GuitarHarmonics = 31;
	/**
	 * Double Bass (finger) (MIDI instrument 32)
	 */
	const int DoubleBassFinger = 32;
	/**
	 * Electric Bass (finger) (MIDI instrument 33)
	 */
	const int ElectricBassFinger = 33;
	/**
	 * Electric Bass (plectrum) (MIDI instrument 34)
	 */
	const int ElectricBassPlectrum = 34;
	/**
	 * Fretless Bass (MIDI instrument 35)
	 */
	const int FretlessBass = 35;
	/**
	 * Slap Bass 1 (MIDI instrument 36)
	 */
	const int SlapBass1 = 36;
	/**
	 * Slap Bass 2 (MIDI instrument 37)
	 */
	const int SlapBass2 = 37;
	/**
	 * Synthesizer Bass 1 (MIDI instrument 38)
	 */
	const int SynthesizerBass1 = 38;
	/**
	 * Synthesizer Bass 2 (MIDI instrument 39)
	 */
	const int SynthesizerBass2 = 39;
	/**
	 * Violin (MIDI instrument 40)
	 */
	const int Violin = 40;
	/**
	 * Viola (MIDI instrument 41)
	 */
	const int Viola = 41;
	/**
	 * Cello (MIDI instrument 42)
	 */
	const int Cello = 42;
	/**
	 * Double Bass (bowed) (MIDI instrument 43)
	 */
	const int DoubleBassBowed = 43;
	/**
	 * Violin (tremolo) (MIDI instrument 44)
	 */
	const int ViolinTremolo = 44;
	/**
	 * Violin (pizzicato) (MIDI instrument 45)
	 */
	const int ViolinPizzicato = 45;
	/**
	 * Orchestra Harp (MIDI instrument 46)
	 */
	const int OrchestraHarp = 46;
	/**
	 * Drum (MIDI instrument 47)
	 */
	const int Drum = 47;
	/**
	 * String Ensemble 1 (MIDI instrument 48)
	 */
	const int StringEnsemble1 = 48;
	/**
	 * String Ensemble 2 (MIDI instrument 49)
	 */
	const int StringEnsemble2 = 49;
	/**
	 * Synthesizer Strings 1 (MIDI instrument 50)
	 */
	const int SynthesizerStrings1 = 50;
	/**
	 * Synthesizer Strings 2 (MIDI instrument 51)
	 */
	const int SynthesizerStrings2 = 51;
	/**
	 * Choir Aahs (MIDI instrument 52)
	 */
	const int ChoirAahs = 52;
	/**
	 * Choir Oohs (MIDI instrument 53)
	 */
	const int ChoirOohs = 53;
	/**
	 * Synthesizer Voice (MIDI instrument 54)
	 */
	const int SynthesizerVoice = 54;
	/**
	 * Orchestra Complete (MIDI instrument 55)
	 */
	const int OrchestraComplete = 55;
	/**
	 * Trumpet (MIDI instrument 56)
	 */
	const int Trumpet = 56;
	/**
	 * Trombone (MIDI instrument 57)
	 */
	const int Trombone = 57;
	/**
	 * Tuba (MIDI instrument 58)
	 */
	const int Tuba = 58;
	/**
	 * Muted Trumpet (MIDI instrument 59)
	 */
	const int MutedTrumpet = 59;
	/**
	 * Horn (MIDI instrument 60)
	 */
	const int Horn = 60;
	/**
	 * Brass Section (MIDI instrument 61)
	 */
	const int BrassSection = 61;
	/**
	 * Synthesizer Brass 1 (MIDI instrument 62)
	 */
	const int SynthesizerBrass1 = 62;
	/**
	 * Synthesizer Brass 2 (MIDI instrument 63)
	 */
	const int SynthesizerBrass2 = 63;
	/**
	 * Soprano Saxophone (MIDI instrument 64)
	 */
	const int SopranoSaxophone = 64;
	/**
	 * Alto Saxophone (MIDI instrument 65)
	 */
	const int AltoSaxophone = 65;
	/**
	 * Tenor Saxophone (MIDI instrument 66)
	 */
	const int TenorSaxophone = 66;
	/**
	 * Baritone Saxophone (MIDI instrument 67)
	 */
	const int BaritoneSaxophone = 67;
	/**
	 * Oboe (MIDI instrument 68)
	 */
	const int Oboe = 68;
	/**
	 * English Horn (MIDI instrument 69)
	 */
	const int EnglishHorn = 69;
	/**
	 * Bassoon (MIDI instrument 70)
	 */
	const int Bassoon = 70;
	/**
	 * Clarinet (MIDI instrument 71)
	 */
	const int Clarinet = 71;
	/**
	 * Piccolo Flute (MIDI instrument 72)
	 */
	const int PiccoloFlute = 72;
	/**
	 * Flute (MIDI instrument 73)
	 */
	const int Flute = 73;
	/**
	 * Recorder (MIDI instrument 74)
	 */
	const int Recorder = 74;
	/**
	 * Pan Pipes (MIDI instrument 75)
	 */
	const int PanPipes = 75;
	/**
	 * Bottle Blow (MIDI instrument 76)
	 */
	const int BottleBlow = 76;
	/**
	 * Shakuhachi (MIDI instrument 77)
	 */
	const int Shakuhachi = 77;
	/**
	 * Whistle (MIDI instrument 78)
	 */
	const int Whistle = 78;
	/**
	 * Ocarina (MIDI instrument 79)
	 */
	const int Ocarina = 79;
	/**
	 * Square (synth) (MIDI instrument 80)
	 */
	const int SquareSynth = 80;
	/**
	 * Saw Tooth (synth) (MIDI instrument 81)
	 */
	const int SawToothSynth = 81;
	/**
	 * Caliope (synth) (MIDI instrument 82)
	 */
	const int CaliopeSynth = 82;
	/**
	 * Chiff (synth) (MIDI instrument 83)
	 */
	const int ChiffSynth = 83;
	/**
	 * Charang (synth) (MIDI instrument 84)
	 */
	const int CharangSynth = 84;
	/**
	 * Voice (synth) (MIDI instrument 85)
	 */
	const int VoiceSynth = 85;
	/**
	 * Fifth (synth) (MIDI instrument 86)
	 */
	const int FifthSynth = 86;
	/**
	 * Brass+Lead (synth) (MIDI instrument 87)
	 */
	const int BrassLeadSynth = 87;
	/**
	 * New Age (synth pad) (MIDI instrument 88)
	 */
	const int NewAgeSynthPad = 88;
	/**
	 * Warm (synth pad) (MIDI instrument 89)
	 */
	const int WarmSynthPad = 89;
	/**
	 * Polysynth (synth pad) (MIDI instrument 90)
	 */
	const int PolysynthSynthPad = 90;
	/**
	 * Choir (synth pad) (MIDI instrument 91)
	 */
	const int ChoirSynthPad = 91;
	/**
	 * Bowed (synth pad) (MIDI instrument 92)
	 */
	const int BowedSynthPad = 92;
	/**
	 * Metallic (synth pad) (MIDI instrument 93)
	 */
	const int MetallicSynthPad = 93;
	/**
	 * Halo (synth pad) (MIDI instrument 94)
	 */
	const int HaloSynthPad = 94;
	/**
	 * Sweep (synth pad) (MIDI instrument 95)
	 */
	const int SweepSynthPad = 95;
	/**
	 * Rain (synth effect) (MIDI instrument 96)
	 */
	const int RainSynthEffect = 96;
	/**
	 * Soundtrack (synth effect) (MIDI instrument 97)
	 */
	const int SoundtrackSynthEffect = 97;
	/**
	 * Crystal (synth effect) (MIDI instrument 98)
	 */
	const int CrystalSynthEffect = 98;
	/**
	 * Atmosphere (synth effect) (MIDI instrument 99)
	 */
	const int AtmosphereSynthEffect = 99;
	/**
	 * Brightness (synth effect) (MIDI instrument 100)
	 */
	const int BrightnessSynthEffect = 100;
	/**
	 * Goblins (synth effect) (MIDI instrument 101)
	 */
	const int GoblinsSynthEffect = 101;
	/**
	 * Echoes (synth effect) (MIDI instrument 102)
	 */
	const int EchoesSynthEffect = 102;
	/**
	 * Sci Fi (synth effect) (MIDI instrument 103)
	 */
	const int SciFiSynthEffect = 103;
	/**
	 * Sitar (MIDI instrument 104)
	 */
	const int Sitar = 104;
	/**
	 * Banjo (MIDI instrument 105)
	 */
	const int Banjo = 105;
	/**
	 * Shamisen (MIDI instrument 106)
	 */
	const int Shamisen = 106;
	/**
	 * Koto (MIDI instrument 107)
	 */
	const int Koto = 107;
	/**
	 * Kalimba (MIDI instrument 108)
	 */
	const int Kalimba = 108;
	/**
	 * Bagpipe (MIDI instrument 109)
	 */
	const int Bagpipe = 109;
	/**
	 * Fiddle (MIDI instrument 110)
	 */
	const int Fiddle = 110;
	/**
	 * Shanai (MIDI instrument 111)
	 */
	const int Shanai = 111;
	/**
	 * Tinkle Bell (MIDI instrument 112)
	 */
	const int TinkleBell = 112;
	/**
	 * Agogo (MIDI instrument 113)
	 */
	const int Agogo = 113;
	/**
	 * Steel Drum (MIDI instrument 114)
	 */
	const int SteelDrum = 114;
	/**
	 * Woodblock (MIDI instrument 115)
	 */
	const int Woodblock = 115;
	/**
	 * Taiko-drum (MIDI instrument 116)
	 */
	const int Taikodrum = 116;
	/**
	 * Melodic Tom (MIDI instrument 117)
	 */
	const int MelodicTom = 117;
	/**
	 * Synthesized Drum (MIDI instrument 118)
	 */
	const int SynthesizedDrum = 118;
	/**
	 * Cymbal Hi-Hat (MIDI instrument 119)
	 */
	const int CymbalHiHat = 119;
	/**
	 * Guitar Fret Noise (MIDI instrument 120)
	 */
	const int GuitarFretNoise = 120;
	/**
	 * Breath Noise (MIDI instrument 121)
	 */
	const int BreathNoise = 121;
	/**
	 * Seashore (MIDI instrument 122)
	 */
	const int Seashore = 122;
	/**
	 * Bird Song (MIDI instrument 123)
	 */
	const int BirdSong = 123;
	/**
	 * Telephone Ring (MIDI instrument 124)
	 */
	const int TelephoneRing = 124;
	/**
	 * Helicopter (MIDI instrument 125)
	 */
	const int Helicopter = 125;
	/**
	 * Applause (MIDI instrument 126)
	 */
	const int Applause = 126;
	/**
	 * Gunshot (MIDI instrument 127)
	 */
	const int Gunshot = 127;

	private static array $instrumentMap = array(
		self::ConcertGrand => 'Concert Grand',
		self::Piano => 'Piano',
		self::ElectricPiano => 'Electric Piano',
		self::HonkyTonk => 'Honky Tonk',
		self::FenderRhodesElectricPiano => 'Fender Rhodes Electric Piano',
		self::PianoWithChorus => 'Piano with Chorus',
		self::Harpsichord => 'Harpsichord',
		self::HohnerClavinetD6 => 'Hohner Clavinet D6',
		self::Celesta => 'Celesta',
		self::Glockenspiel => 'Glockenspiel',
		self::MusicBox => 'Music Box',
		self::Vibraphone => 'Vibraphone',
		self::Marimba => 'Marimba',
		self::Xylophone => 'Xylophone',
		self::TubularBells => 'Tubular Bells',
		self::Dulcimer => 'Dulcimer',
		self::HammondOrgan => 'Hammond Organ',
		self::PercussiveOrgan => 'Percussive Organ',
		self::RockOrgan => 'Rock Organ',
		self::ChurchOrgan => 'Church Organ',
		self::ReedOrgan => 'Reed Organ',
		self::Accordion => 'Accordion',
		self::Harmonica => 'Harmonica',
		self::TangoAccordion => 'Tango Accordion',
		self::AcousticGuitarNylon => 'Acoustic Guitar (nylon)',
		self::AcousticGuitarSteel => 'Acoustic Guitar (steel)',
		self::ElectricGuitarJazz => 'Electric Guitar (jazz)',
		self::ElectricGuitarClean => 'Electric Guitar (clean)',
		self::ElectricGuitarMuted => 'Electric Guitar (muted)',
		self::ElectricGuitarOverdriven => 'Electric Guitar (overdriven)',
		self::ElectricGuitarDistorted => 'Electric Guitar (distorted)',
		self::GuitarHarmonics => 'Guitar Harmonics',
		self::DoubleBassFinger => 'Double Bass (finger)',
		self::ElectricBassFinger => 'Electric Bass (finger)',
		self::ElectricBassPlectrum => 'Electric Bass (plectrum)',
		self::FretlessBass => 'Fretless Bass',
		self::SlapBass1 => 'Slap Bass 1',
		self::SlapBass2 => 'Slap Bass 2',
		self::SynthesizerBass1 => 'Synthesizer Bass 1',
		self::SynthesizerBass2 => 'Synthesizer Bass 2',
		self::Violin => 'Violin',
		self::Viola => 'Viola',
		self::Cello => 'Cello',
		self::DoubleBassBowed => 'Double Bass (bowed)',
		self::ViolinTremolo => 'Violin (tremolo)',
		self::ViolinPizzicato => 'Violin (pizzicato)',
		self::OrchestraHarp => 'Orchestra Harp',
		self::Drum => 'Drum',
		self::StringEnsemble1 => 'String Ensemble 1',
		self::StringEnsemble2 => 'String Ensemble 2',
		self::SynthesizerStrings1 => 'Synthesizer Strings 1',
		self::SynthesizerStrings2 => 'Synthesizer Strings 2',
		self::ChoirAahs => 'Choir Aahs',
		self::ChoirOohs => 'Choir Oohs',
		self::SynthesizerVoice => 'Synthesizer Voice',
		self::OrchestraComplete => 'Orchestra Complete',
		self::Trumpet => 'Trumpet',
		self::Trombone => 'Trombone',
		self::Tuba => 'Tuba',
		self::MutedTrumpet => 'Muted Trumpet',
		self::Horn => 'Horn',
		self::BrassSection => 'Brass Section',
		self::SynthesizerBrass1 => 'Synthesizer Brass 1',
		self::SynthesizerBrass2 => 'Synthesizer Brass 2',
		self::SopranoSaxophone => 'Soprano Saxophone',
		self::AltoSaxophone => 'Alto Saxophone',
		self::TenorSaxophone => 'Tenor Saxophone',
		self::BaritoneSaxophone => 'Baritone Saxophone',
		self::Oboe => 'Oboe',
		self::EnglishHorn => 'English Horn',
		self::Bassoon => 'Bassoon',
		self::Clarinet => 'Clarinet',
		self::PiccoloFlute => 'Piccolo Flute',
		self::Flute => 'Flute',
		self::Recorder => 'Recorder',
		self::PanPipes => 'Pan Pipes',
		self::BottleBlow => 'Bottle Blow',
		self::Shakuhachi => 'Shakuhachi',
		self::Whistle => 'Whistle',
		self::Ocarina => 'Ocarina',
		self::SquareSynth => 'Square (synth)',
		self::SawToothSynth => 'Saw Tooth (synth)',
		self::CaliopeSynth => 'Caliope (synth)',
		self::ChiffSynth => 'Chiff (synth)',
		self::CharangSynth => 'Charang (synth)',
		self::VoiceSynth => 'Voice (synth)',
		self::FifthSynth => 'Fifth (synth)',
		self::BrassLeadSynth => 'Brass+Lead (synth)',
		self::NewAgeSynthPad => 'New Age (synth pad)',
		self::WarmSynthPad => 'Warm (synth pad)',
		self::PolysynthSynthPad => 'Polysynth (synth pad)',
		self::ChoirSynthPad => 'Choir (synth pad)',
		self::BowedSynthPad => 'Bowed (synth pad)',
		self::MetallicSynthPad => 'Metallic (synth pad)',
		self::HaloSynthPad => 'Halo (synth pad)',
		self::SweepSynthPad => 'Sweep (synth pad)',
		self::RainSynthEffect => 'Rain (synth effect)',
		self::SoundtrackSynthEffect => 'Soundtrack (synth effect)',
		self::CrystalSynthEffect => 'Crystal (synth effect)',
		self::AtmosphereSynthEffect => 'Atmosphere (synth effect)',
		self::BrightnessSynthEffect => 'Brightness (synth effect)',
		self::GoblinsSynthEffect => 'Goblins (synth effect)',
		self::EchoesSynthEffect => 'Echoes (synth effect)',
		self::SciFiSynthEffect => 'Sci Fi (synth effect)',
		self::Sitar => 'Sitar',
		self::Banjo => 'Banjo',
		self::Shamisen => 'Shamisen',
		self::Koto => 'Koto',
		self::Kalimba => 'Kalimba',
		self::Bagpipe => 'Bagpipe',
		self::Fiddle => 'Fiddle',
		self::Shanai => 'Shanai',
		self::TinkleBell => 'Tinkle Bell',
		self::Agogo => 'Agogo',
		self::SteelDrum => 'Steel Drum',
		self::Woodblock => 'Woodblock',
		self::Taikodrum => 'Taiko-drum',
		self::MelodicTom => 'Melodic Tom',
		self::SynthesizedDrum => 'Synthesized Drum',
		self::CymbalHiHat => 'Cymbal Hi-Hat',
		self::GuitarFretNoise => 'Guitar Fret Noise',
		self::BreathNoise => 'Breath Noise',
		self::Seashore => 'Seashore',
		self::BirdSong => 'Bird Song',
		self::TelephoneRing => 'Telephone Ring',
		self::Helicopter => 'Helicopter',
		self::Applause => 'Applause',
		self::Gunshot => 'Gunshot',
	);

	/**
	 * Gets the name of the specified MIDI instrument
	 *
	 * @param int $instrument One of the Instrument constants
	 * @return string The friendly name of the MIDI instrument
	 * @throws InvalidArgumentException
	 */
	public static function getInstrumentName(int $instrument): string {
		if (!isset(self::$instrumentMap[$instrument])) {
			throw new InvalidArgumentException('Invalid instrument; use one of the \Tmont\Midi\Instrument constants');
		}

		return self::$instrumentMap[$instrument];
	}
}
