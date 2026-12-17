<?php

use Tmont\Midi\Delta;
use Tmont\Midi\Emit\File;
use Tmont\Midi\Emit\Track;
use Tmont\Midi\Event\ControllerEvent;
use Tmont\Midi\Event\EndOfTrackEvent;
use Tmont\Midi\Event\InstrumentNameEvent;
use Tmont\Midi\Event\KeySignatureEvent;
use Tmont\Midi\Event\NoteOffEvent;
use Tmont\Midi\Event\NoteOnEvent;
use Tmont\Midi\Event\ProgramChangeEvent;
use Tmont\Midi\Event\SetTempoEvent;
use Tmont\Midi\Event\TextEvent;
use Tmont\Midi\Event\TimeSignatureEvent;
use Tmont\Midi\Util\Controller;
use Tmont\Midi\Util\Instrument;
use Tmont\Midi\Util\Note;
use Tmont\Midi\Event\TrackNameEvent;

require_once dirname(__DIR__) . '/vendor/autoload.php';

function usage(): void {
	$script = __FILE__;
	echo <<<USAGE
php {$script} -o=/path/to/output.mid [-h]

Generates a sample MIDI file using the emit capabilities of the
PHP MIDI Parser library.

-h         Show this message
-o=file    File to write the MIDI data to, defaults to "emit.mid"

USAGE;
}

$options = getopt('o::h');
if (isset($options['h'])) {
	usage();
	exit();
}

$start = hrtime(true);

$targetFile = $options['o'] ?? __DIR__  . '/emit.mid';
$file = new File(192);
$timer = $file->getTimer();

$tempoNumerator = 1_000_000 * 60;

$pianoRhChannel = 0;
$pianoLhChannel = 1;
$lowStringsChannel = 2;
$highStringsChannel = 3;
$synthChannel1 = 4;
$synthChannel2 = 5;
$brassChannel = 6;
$hornChannel = 7;
$harpChannel = 8;

$pickUpLength = $timer->quarterNote() + $timer->sixtyFourthNote();

$fadeOut = function (Track $track, int $length, array $channels, array $startVolume, int $initialDelta = 0) use ($timer) {
	$remainingTicks = $length;
	$ticksPer = $timer->sixteenthNote();

	$numEvents = ceil($remainingTicks / $ticksPer);

	if ($initialDelta) {
		$delta = $initialDelta;
		foreach ($channels as $j => $channel) {
			$volume = $startVolume[$j];
			$track->appendEvent(new ControllerEvent($channel, Controller::MAIN_VOLUME, $volume), new Delta($delta));
			$delta = 0;
		}
	}

	for ($i = 1; $i <= $numEvents; $i++) {
		$delta = $ticksPer;
		foreach ($channels as $j => $channel) {
			$volume = max(0, round($startVolume[$j] - ($startVolume[$j] / $numEvents * $i)));
			$track->appendEvent(new ControllerEvent($channel, Controller::MAIN_VOLUME, $volume), new Delta($delta));
			$delta = 0;
		}
	}
};

$infoTrack = new Track()
	->appendEvent(new SetTempoEvent($tempoNumerator / 72))
	->appendEvent(new KeySignatureEvent(0, 0))
	->appendEvent(new TextEvent('Emit demo for the PHP MIDI Parser library (https://phpmidiparser.com/)'))
	->appendEvent(new TimeSignatureEvent(17, 64, $timer->sixtyFourthNote()))
	->appendEvent(new TimeSignatureEvent(4, 4, $timer->getTimeDivision()), new Delta($pickUpLength))
	->appendEvent(new EndOfTrackEvent());

$velocity = 100;
$pianoVolume = 90;
$piano = new Track()
	->appendEvent(new TrackNameEvent('Piano'))
	->appendEvent(new InstrumentNameEvent('Piano'))
	->appendEvent(new ProgramChangeEvent($pianoRhChannel, Instrument::ConcertGrand))
	->appendEvent(new ProgramChangeEvent($pianoLhChannel, Instrument::ConcertGrand))
	->appendEvent(new ControllerEvent($pianoRhChannel, Controller::MAIN_VOLUME, 90))
	->appendEvent(new ControllerEvent($pianoLhChannel, Controller::MAIN_VOLUME, 60))

	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::C4, $velocity), new Delta($pickUpLength))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::E4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::G4, $velocity))

	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::C2, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::C2, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::G2, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::G2, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::C3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::C3, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::E3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::E3, 0), new Delta($timer->eighthNote()))

	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::C4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::E4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::G4, 0))

	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::B3, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::D4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::G4, $velocity))

	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::G3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::G3, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::D3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::D3, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::G2, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::G2, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::D3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::D3, 0), new Delta($timer->eighthNote()))

	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::B3, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::D4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::G4, 0))

	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::A3, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::C4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::DSharp4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::G4, $velocity))

	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::DSharp3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::DSharp3, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::DSharp2, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::DSharp2, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::G2, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::G2, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::C3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::C3, 0), new Delta($timer->eighthNote()))

	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::A3, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::C4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::DSharp4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::G4, 0))

	->appendEvent(new ControllerEvent($pianoRhChannel, Controller::MAIN_VOLUME, 80))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::GSharp3, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::C4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::D4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::F4, $velocity))

	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::D3, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::D3, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::GSharp2, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::GSharp2, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::D2, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::D2, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::GSharp1, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::GSharp1, 0), new Delta($timer->eighthNote()))

	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::GSharp3, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::C4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::D4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::F4, 0))

	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::E4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::C4, $velocity))
	->appendEvent(new NoteOnEvent($pianoRhChannel, Note::G3, $velocity))

	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::G1, $velocity))
	->appendEvent(new ControllerEvent($pianoLhChannel, Controller::MAIN_VOLUME, 120))
	->appendEvent(new NoteOnEvent($pianoLhChannel, Note::C1, $velocity), new Delta($timer->halfNote()));

$fadeOut($piano, $timer->halfNote(), [ $pianoRhChannel, $pianoLhChannel ], [ $pianoVolume, 120 ], $timer->halfNote() + $timer->quarterNote());

$piano
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::E4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::C4, 0))
	->appendEvent(new NoteOffEvent($pianoRhChannel, Note::G3, 0))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::G1, $velocity))
	->appendEvent(new NoteOffEvent($pianoLhChannel, Note::C1, $velocity))
	->appendEvent(new EndOfTrackEvent());

$strings = new Track()
	->appendEvent(new TrackNameEvent('Low strings'))
	->appendEvent(new InstrumentNameEvent('String Ensemble'))
	->appendEvent(new ProgramChangeEvent($lowStringsChannel, Instrument::StringEnsemble1))
	->appendEvent(new ControllerEvent($lowStringsChannel, Controller::MAIN_VOLUME, 60))

	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::C3, $velocity), new Delta($pickUpLength))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::G2, $velocity))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::C2, $velocity))

	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::C3, 0), new Delta($timer->halfNote()))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::C2, 0))

	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::B2, $velocity))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::B1, $velocity))

	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::B2, 0), new Delta($timer->halfNote()))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::B1, 0))

	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::A2, $velocity))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::A1, $velocity))

	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::A2, 0), new Delta($timer->halfNote()))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::G2, 0))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::A1, 0))

	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::GSharp2, $velocity))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::F2, $velocity))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::GSharp1, $velocity))

	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::GSharp2, 0), new Delta($timer->halfNote()))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::F2, 0))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::GSharp1, 0))

	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::C3, $velocity))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::C2, $velocity))
	->appendEvent(new NoteOnEvent($lowStringsChannel, Note::C1, $velocity));

$fadeOut($strings, $timer->wholeNote(), [$lowStringsChannel], [60], $timer->halfNote());

$strings
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::C3, 0))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::C2, 0))
	->appendEvent(new NoteOffEvent($lowStringsChannel, Note::C1, 0))
	->appendEvent(new EndOfTrackEvent());

$highStrings = new Track()
	->appendEvent(new TrackNameEvent('High strings'))
	->appendEvent(new InstrumentNameEvent('Violin'))
	->appendEvent(new ProgramChangeEvent($highStringsChannel, Instrument::Violin))
	->appendEvent(new ControllerEvent($highStringsChannel, Controller::MAIN_VOLUME, 65))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::E5, $velocity), new Delta($pickUpLength))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::C5, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::E5, 0), new Delta($timer->quarterNote()))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::C5, 0))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::F5, $velocity))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::D5, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::F5, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::D5, 0))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::E5, $velocity))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::C5, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::E5, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::C5, 0))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::D5, $velocity))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::B4, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::D5, 0), new Delta($timer->halfNote()))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::B4, 0))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::DSharp5, $velocity))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::C5, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::DSharp5, 0), new Delta($timer->quarterNote()))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::C5, 0))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::C5, $velocity))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::A4, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::A4, 0), new Delta($timer->quarterNote()))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::GSharp4, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::C5, 0), new Delta($timer->quarterNote()))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::D5, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::GSharp4, 0), new Delta($timer->eighthNote()))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::F4, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::D5, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::C5, $velocity))

	->appendEvent(new NoteOffEvent($highStringsChannel, Note::F4, 0), new Delta($timer->quarterNote()))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::E4, $velocity))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::E4, 0), new Delta($timer->eighthNote()))
	->appendEvent(new NoteOnEvent($highStringsChannel, Note::D4, $velocity))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::D4, 0), new Delta($timer->eighthNote()))

	->appendEvent(new NoteOnEvent($highStringsChannel, Note::E4, $velocity));

$fadeOut($highStrings, $timer->halfNote(), [$highStringsChannel], [65], $timer->halfNote());

$highStrings
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::E4, 0))
	->appendEvent(new NoteOffEvent($highStringsChannel, Note::C5, 0))
	->appendEvent(new EndOfTrackEvent());

$synth = new Track()
	->appendEvent(new TrackNameEvent('Synthesizer'))
	->appendEvent(new InstrumentNameEvent('Synth'))
	->appendEvent(new ProgramChangeEvent($synthChannel1, Instrument::SquareSynth))
	->appendEvent(new ProgramChangeEvent($synthChannel2, Instrument::SquareSynth))
	->appendEvent(new ControllerEvent($synthChannel1, Controller::MAIN_VOLUME, 32))
	->appendEvent(new ControllerEvent($synthChannel2, Controller::MAIN_VOLUME, 32))

	->appendEvent(new NoteOnEvent($synthChannel1, Note::G5, $velocity), new Delta($pickUpLength))
	->appendEvent(new NoteOnEvent($synthChannel2, Note::C5, $velocity))

	->appendEvent(new NoteOffEvent($synthChannel2, Note::C5, 0), new Delta($timer->halfNote()))

	->appendEvent(new NoteOnEvent($synthChannel2, Note::D5, $velocity))

	->appendEvent(new NoteOffEvent($synthChannel2, Note::D5, 0), new Delta($timer->halfNote()))

	->appendEvent(new NoteOnEvent($synthChannel2, Note::DSharp5, $velocity))

	->appendEvent(new NoteOffEvent($synthChannel2, Note::DSharp5, 0), new Delta($timer->halfNote()))
	->appendEvent(new NoteOffEvent($synthChannel1, Note::G5, 0))

	->appendEvent(new NoteOnEvent($synthChannel1, Note::GSharp5, $velocity))
	->appendEvent(new NoteOnEvent($synthChannel2, Note::D5, $velocity))

	->appendEvent(new NoteOffEvent($synthChannel1, Note::GSharp5, 0), new Delta($timer->halfNote()))
	->appendEvent(new NoteOffEvent($synthChannel2, Note::D5, 0))

	->appendEvent(new NoteOnEvent($synthChannel1, Note::G5, $velocity))
	->appendEvent(new NoteOnEvent($synthChannel2, Note::C5, $velocity));

$fadeOut($synth, $timer->wholeNote(), [$synthChannel1, $synthChannel2], [32, 32], $timer->halfNote());

$synth
	->appendEvent(new NoteOffEvent($synthChannel1, Note::G5, 0))
	->appendEvent(new NoteOffEvent($synthChannel2, Note::C5, 0))
	->appendEvent(new EndOfTrackEvent());

$brass = new Track()
	->appendEvent(new TrackNameEvent('Brass Ensemble'))
	->appendEvent(new InstrumentNameEvent('Brass'))
	->appendEvent(new ProgramChangeEvent($brassChannel, Instrument::SynthesizerBrass1))
	->appendEvent(new ControllerEvent($brassChannel, Controller::MAIN_VOLUME, 50));


$appendBrass = function($note1, $note2, $initialDelta = 0) use ($brass, $brassChannel, $velocity, $timer): void {
	for ($i = 0; $i < 4; $i++) {
		$brass
			->appendEvent(new NoteOnEvent($brassChannel, $note1, $velocity), new Delta($initialDelta))
			->appendEvent(new NoteOnEvent($brassChannel, $note2, $velocity))
			->appendEvent(new NoteOffEvent($brassChannel, $note1, 0), new Delta($timer->sixteenthNote()))
			->appendEvent(new NoteOffEvent($brassChannel, $note2, 0));

		$initialDelta = $timer->sixteenthNote();
	}
};

$appendBrass(Note::C2, Note::C1, $pickUpLength);
$appendBrass(Note::G2, Note::G1, $timer->sixteenthNote());
$appendBrass(Note::A2, Note::A1, $timer->sixteenthNote());
$appendBrass(Note::GSharp2, Note::GSharp1, $timer->sixteenthNote());

$brass
	->appendEvent(new NoteOnEvent($brassChannel, Note::C2, $velocity), new Delta($timer->sixteenthNote()))
	->appendEvent(new NoteOnEvent($brassChannel, Note::C1, $velocity));

$fadeOut($brass, $timer->halfNote(), [$brassChannel], [50], $timer->halfNote());

$brass
	->appendEvent(new NoteOffEvent($brassChannel, Note::C2, 0))
	->appendEvent(new NoteOffEvent($brassChannel, Note::C1, 0))
	->appendEvent(new EndOfTrackEvent());

$horn = new Track()
	->appendEvent(new TrackNameEvent('Horn'))
	->appendEvent(new InstrumentNameEvent('Horn'))
	->appendEvent(new ProgramChangeEvent($hornChannel, Instrument::EnglishHorn))
	->appendEvent(new ControllerEvent($hornChannel, Controller::MAIN_VOLUME, 100))

	->appendEvent(new NoteOnEvent($hornChannel, Note::GSharp4, $velocity), new Delta($pickUpLength + $timer->wholeNote() + $timer->halfNote()))
	->appendEvent(new NoteOffEvent($hornChannel, Note::GSharp4, 0), new Delta($timer->quarterNote()))
	->appendEvent(new NoteOnEvent($hornChannel, Note::F4, $velocity))
	->appendEvent(new NoteOffEvent($hornChannel, Note::F4, 0), new Delta($timer->quarterNote()))
	->appendEvent(new NoteOnEvent($hornChannel, Note::G4, $velocity));

$fadeOut($horn, $timer->halfNote(), [$hornChannel], [100], $timer->wholeNote());

$horn
	->appendEvent(new NoteOffEvent($hornChannel, Note::G4, 0))
	->appendEvent(new EndOfTrackEvent());

$harp = new Track()
	->appendEvent(new TrackNameEvent('Harp'))
	->appendEvent(new InstrumentNameEvent('Harp'))
	->appendEvent(new ProgramChangeEvent($harpChannel, Instrument::OrchestraHarp))
	->appendEvent(new ControllerEvent($harpChannel, Controller::MAIN_VOLUME, 75));

$harpNote = function (int $note, int $length = 0) use ($harp, $velocity, $harpChannel, $timer) {
	$length = $length ?: $timer->thirtySecondNote();
	$harp
		->appendEvent(new NoteOnEvent($harpChannel, $note, $velocity))
		->appendEvent(new NoteOffEvent($harpChannel, $note, 0), new Delta($length));
};

$sixtyFourth = $timer->sixtyFourthNote();
$harpNote(Note::B3, $sixtyFourth);
$harpNote(Note::C4, $sixtyFourth);
$harpNote(Note::D4, $sixtyFourth);
$harpNote(Note::E4, $sixtyFourth);
$harpNote(Note::F4, $sixtyFourth);
$harpNote(Note::G4, $sixtyFourth);
$harpNote(Note::A4, $sixtyFourth);
$harpNote(Note::B4, $sixtyFourth);
$harpNote(Note::C5, $sixtyFourth);
$harpNote(Note::D5, $sixtyFourth);
$harpNote(Note::E5, $sixtyFourth);
$harpNote(Note::F5, $sixtyFourth);
$harpNote(Note::G5, $sixtyFourth);
$harpNote(Note::A5, $sixtyFourth);
$harpNote(Note::B5, $sixtyFourth);
$harpNote(Note::C6, $sixtyFourth);
$harpNote(Note::D6, $sixtyFourth);

$harp
	->appendEvent(new NoteOnEvent($harpChannel, Note::F3, $velocity), new Delta($timer->wholeNote() + $timer->quarterNote() + $timer->eighthNote() + $timer->sixteenthNote() + $timer->thirtySecondNote()))
	->appendEvent(new NoteOffEvent($harpChannel, Note::F3, 0), new Delta($timer->thirtySecondNote()));

$harpNote(Note::G3);
$harpNote(Note::GSharp3);
$harpNote(Note::ASharp3);
$harpNote(Note::C4);
$harpNote(Note::D4);
$harpNote(Note::E4);
$harpNote(Note::F4);
$harpNote(Note::G4);
$harpNote(Note::GSharp4);
$harpNote(Note::ASharp4);
$harpNote(Note::C5);
$harpNote(Note::D5);
$harpNote(Note::E5);
$harpNote(Note::F5);
$harpNote(Note::G5);
$harpNote(Note::GSharp5);
$harpNote(Note::G5);

$harp
	->appendEvent(new EndOfTrackEvent());

$file
	->addTrack($infoTrack)
	->addTrack($piano)
	->addTrack($strings)
	->addTrack($highStrings)
	->addTrack($synth)
	->addTrack($brass)
	->addTrack($horn)
	->addTrack($harp)
	->save($targetFile);

$end = round((hrtime(true) - $start) / 1_000_000_000, 3);
echo "wrote to {$targetFile} in {$end}s" . PHP_EOL;
