<?php

use Tmont\Midi\Event\SetTempoEvent;
use Tmont\Midi\Parsing\FileParser;

require_once 'vendor/autoload.php';

function usage(): void {
	$script = __FILE__;
	echo <<<USAGE
php {$script} -i=input.mid -t=modifier [-o=output.mid] [-h]

Changes the tempo of a MIDI file

-h         Show this message
-i=file    MIDI file to modify
-o=file    File to write the MIDI data to, defaults to "{input}-tempo.mid"
-t=num     Multiplier for new tempo, e.g. "2.5" will speed up by 2.5x

USAGE;
}

$options = getopt('i:o::t:h');
if (isset($options['h'])) {
	usage();
	exit();
}

if (!$options) {
	usage();
	exit(1);
}

if (!isset($options['i'], $options['t'])) {
	usage();
	exit(1);
}

$start = hrtime(true);

$input = $options['i'];
$inputInfo = pathinfo($input);
$output = $options['o'] ?? "{$inputInfo['dirname']}/{$inputInfo['filename']}-tempo.mid";

$parser = new FileParser();
$parser->load($input);

$newFile = new SplFileObject($output, 'wb');
$newFile->ftruncate(0);
$modifier = floatval($options['t']);

while ($chunk = $parser->parse()) {
	if ($chunk instanceof SetTempoEvent) {
		$data = $chunk->getData()[2];
		$mpqn = ($data[0] << 16) | ($data[1] << 8) | $data[2];
		$chunk = new SetTempoEvent(round($mpqn / $modifier));
	}

	$newFile->fwrite($chunk->toBinary());
}

$end = round((hrtime(true) - $start) / 1_000_000_000, 3);
echo "wrote to {$newFile->getRealPath()} in {$end}s" . PHP_EOL;
