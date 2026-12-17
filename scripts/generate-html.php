<?php

use Tmont\Midi\Parsing\FileParser;
use Tmont\Midi\Reporting\FilePrinter;
use Tmont\Midi\Reporting\HtmlFormatter;
use Tmont\Midi\Reporting\MultiFilePrinter;

require_once dirname(__DIR__) . '/vendor/autoload.php';

function usage(): void {
	$script = __FILE__;
	echo <<<USAGE
php {$script} -f=/path/to/input.mid -o=/path/to/output [-m] [-h]

Generate an HTML report of a MIDI file.

-h         Show this message
-i=file    The MIDI file to parse
-m         Enable multifile output
-o=dir     Directory to write the report to

USAGE;
}

$options = getopt('i:o:mh');
if (isset($options['h'])) {
	usage();
	exit();
}

if (!$options) {
	usage();
	exit(1);
}

if (!isset($options['i'], $options['o'])) {
	usage();
	exit(1);
}

$start = hrtime(true);

$parser = new FileParser();
$parser->setThrowOnExpectedEOF(false);
$input = $options['i'];
echo "loading {$input}" . PHP_EOL;
$parser->load($input);
$formatter = new HtmlFormatter();

$printer = isset($options['m']) ?
	new MultiFilePrinter($formatter, $parser) :
	new FilePrinter($formatter, $parser);

$outputDir = $options['o'];
echo "writing to {$outputDir}" . PHP_EOL;
$printer->setParameter('target', $outputDir);
if ($printer instanceof MultiFilePrinter) {
	echo 'enabling multifile mode' . PHP_EOL;
	$formatter->setMultiFile(true);
} else {
	$printer->setFile($outputDir . DIRECTORY_SEPARATOR . 'index.html');
}
$printer->printAll();

$end = round((hrtime(true) - $start) / 1_000_000_000, 3);
echo "created HTML report for {$input} at {$outputDir} in {$end}s" . PHP_EOL;
