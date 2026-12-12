# PHP MIDI Parser

A PHP library to parse MIDI data.

Requires PHP >= 8.4.0. For PHP versions prior to 8.4.0 use v1.x.

Licensed under [WTFPL](https://github.com/tmont/midiparser/blob/master/LICENSE)

Cooler-looking information at the [website](https://phpmidiparser.com/).

## Installation
```bash
composer install tmont/midiparser
```

## Usage
Load the library using composer's autoload:

```php
require_once 'vendor/autoload.php';
```

Generate a text report on stdout:

```php
$parser = new FileParser();

$parser->load('/path/to/midi/file.mid');
// alternatively, directly pass MIDI data
$midiData = base64_encode(file_get_contents('/path/to/midi/file.mid'));
$parser->load('data://audio/midi;base64,' . $midiData);

$printer = new Printer(new TextFormatter(), $parser);
$printer->printAll();
```

Generate an HTML report:

```php
$parser = new FileParser();
$parser->load('/path/to/midi/file.mid');

$formatter = new HtmlFormatter();
$formatter->setMultiFile(true); // leave false and use FilePrinter for one gigantic file

$printer = new MultiFilePrinter($formatter, $parser, './output');
$printer->printAll();
```

Use the parser directly:

```php
// this will print every "Note On" event with note name and velocity (e.g. volume)
// along with the track name
$parser = new FileParser();
$parser->load('/path/to/midi/file.mid');

$currentTrackName = null;
while ($chunk = $parser->parse()) {
    if ($chunk instanceof Event\TrackNameEvent) {
        $currentTrackName = $chunk->getParamDescription();
    } else if ($chunk instanceof Event\NoteOnEvent) {
        list($channel, $noteNumber, $velocity) = $chunk->getData();
        if ($velocity) {
            // MIDI generators often use a NOTE ON event with a velocity of 0
            // to stop playing a note in lieu of a NOTE OFF event
            $noteName = Note::getNoteName($noteNumber);
            echo "{$currentTrackName}: [{$channel}] {$noteName} (velocity={$velocity})" . PHP_EOL;
        }
    }
}
```

## Development
```bash
# install dependencies
composer install

# run tests
composer run test

# run tests with coverage
composer run coverage
 ```
