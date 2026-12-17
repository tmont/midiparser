<?php

use Tmont\Midi\Event\KeySignatureEvent;
use Tmont\Midi\Event\NoteOffEvent;
use Tmont\Midi\Event\NoteOnEvent;
use Tmont\Midi\Parsing\FileParser;
use Tmont\Midi\Util\Key;

require_once 'vendor/autoload.php';

function usage(): void {
	$script = __FILE__;
	echo <<<USAGE
php {$script} -i=input.mid -s=semitones [-o=output.mid] [-h]

Transposes a MIDI file up or down a specified number of semitones.
Also updates key signature events.

-h         Show this message
-i=file    MIDI file to transpose
-o=file    File to write the MIDI data to, defaults to "{input}-transposed.mid"
-s=num     Number of semitones to transpose, e.g. 2 to transpose up
           one step, or -7 to transpose down a fifth

USAGE;
}

$options = getopt('i:o::s:h');
if (isset($options['h'])) {
	usage();
	exit();
}

if (!$options) {
	usage();
	exit(1);
}

if (!isset($options['s'], $options['i'])) {
	usage();
	exit(1);
}

$start = hrtime(true);

$input = $options['i'];
$inputInfo = pathinfo($input);
$output = $options['o'] ?? "{$inputInfo['dirname']}/{$inputInfo['filename']}-transposed.mid";

$parser = new FileParser();
$parser->load($input);

$newFile = new SplFileObject($output, 'wb');
$newFile->ftruncate(0);
$semitones = intval($options['s']);

while ($chunk = $parser->parse()) {
	if ($chunk instanceof NoteOnEvent || $chunk instanceof NoteOffEvent) {
		list($channel, $note, $velocity) = $chunk->getData();
		$class = get_class($chunk);
		$chunk = new $class($channel, $note + $semitones, $velocity);
	} else if ($chunk instanceof KeySignatureEvent) {
		$sharpMap = [ 0, 7, 2, 9, 4, 11, 6, 1, 8, 3, 10, 5 ];
		$flatMap = array_map(fn ($x) => (12 - $x) % 12, $sharpMap);
		list($accidentals, $mode) = $chunk->getData()[2];

		$index = (($semitones % 12) + 12) % 12;
		$newSharps = $accidentals < 200 ? $accidentals + $sharpMap[$index] : 0;
		$newFlats = $accidentals >= 200 ? $accidentals + $flatMap[$index] : 0;

		// prefer 3 flats over 9 sharps, 3 sharps over 9 flats, etc.
		$newAccidentals = $newSharps > 7 ?
			256 - (12 - ($newSharps % 12)) :
			($newSharps > 0 ? $newSharps :
				($newFlats > 7 ? 12 - ($newFlats % 12) : 256 - $newFlats)
			);

		$oldKey = $chunk->getParamDescription();
		$chunk = new KeySignatureEvent($newAccidentals, $mode);
		echo "transposing key from {$oldKey} -> {$chunk->getParamDescription()}" . PHP_EOL;
	}

	$newFile->fwrite($chunk->toBinary());
}

$end = round((hrtime(true) - $start) / 1_000_000_000, 3);
echo "wrote to {$newFile->getRealPath()} in {$end}s" . PHP_EOL;
