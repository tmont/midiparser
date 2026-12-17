<?php

/**
 * @package    Midi
 * @subpackage Util
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Util;

use InvalidArgumentException;

/**
 * Enumeration representing the different MIDI controllers
 *
 * @package    Midi
 * @subpackage Util
 */
final class Controller {
	/**
	 * Bank Select
	 */
	const int BANK_SELECT = 0x0;
	/**
	 * Modulation
	 */
	const int MODULATION = 0x1;
	/**
	 * Breath Controller
	 */
	const int BREATH_CONTROLLER = 0x2;
	/**
	 * Foot Controller
	 */
	const int FOOT_CONTROLLER = 0x4;
	/**
	 * Portamento Time
	 */
	const int PORTAMENTO_TIME = 0x5;
	/**
	 * Data Entry (most significant bits)
	 */
	const int DATA_ENTRY = 0x6;
	/**
	 * Main Volume
	 */
	const int MAIN_VOLUME = 0x7;
	/**
	 * Balance
	 */
	const int BALANCE = 0x8;
	/**
	 * Pan
	 */
	const int PAN = 0xA;
	/**
	 * Expression Controller
	 */
	const int EXPRESSION_CONTROLLER = 0xB;
	/**
	 * Effect Controller #1
	 */
	const int EFFECT_CONTROLLER1 = 0xC;
	/**
	 * Effect Controller #2
	 */
	const int EFFECT_CONTROLLER2 = 0xD;
	/**
	 * General Purpose Controller #1
	 */
	const int GENERAL_PURPOSE_CONTROLLER1 = 0x10;
	/**
	 * General Purpose Controller #2
	 */
	const int GENERAL_PURPOSE_CONTROLLER2 = 0x11;
	/**
	 * General Purpose Controller #3
	 */
	const int GENERAL_PURPOSE_CONTROLLER3 = 0x12;
	/**
	 * General Purpose Controller #4
	 */
	const int GENERAL_PURPOSE_CONTROLLER4 = 0x13;
	/**
	 * Bank Select (least significant bits)
	 */
	const int LSB0 = 0x20;
	/**
	 * Modulation (least significant bits)
	 */
	const int LSB1 = 0x21;
	/**
	 * Breath Controller (least significant bits)
	 */
	const int LSB2 = 0x22;
	/**
	 * Foot Controller (least significant bits)
	 */
	const int LSB4 = 0x24;
	/**
	 * Portamento Time (least significant bits)
	 */
	const int LSB5 = 0x25;
	/**
	 * Data Entry (least significant bits)
	 */
	const int LSB6 = 0x26;
	/**
	 * Main Volume (least significant bits)
	 */
	const int LSB7 = 0x27;
	/**
	 * Balance (least significant bits)
	 */
	const int LSB8 = 0x28;
	/**
	 * Pan (least significant bits)
	 */
	const int LSB10 = 0x2A;
	/**
	 * Expression Controller (least significant bits)
	 */
	const int LSB11 = 0x2B;
	/**
	 * Effect Controller #1 (least significant bits)
	 */
	const int LSB12 = 0x2C;
	/**
	 * Effect Controller #2 (least significant bits)
	 */
	const int LSB13 = 0x2D;
	/**
	 * General Purpose Controller #1 (least significant bits)
	 */
	const int LSB16 = 0x30;
	/**
	 * General Purpose Controller #2 (least significant bits)
	 */
	const int LSB17 = 0x31;
	/**
	 * General Purpose Controller #3 (least significant bits)
	 */
	const int LSB18 = 0x32;
	/**
	 * General Purpose Controller #4 (least significant bits)
	 */
	const int LSB19 = 0x33;
	/**
	 * Damper Pedal
	 */
	const int DAMPER_PEDAL = 0x40;
	/**
	 * Portamento
	 */
	const int PORTAMENTO = 0x41;
	/**
	 * Sostenuto Pedal
	 */
	const int SOSTENUTO = 0x42;
	/**
	 * Soft Pedal
	 */
	const int SOFT_PEDAL = 0x43;
	/**
	 * Legato Footswitch
	 */
	const int LEGATO_FOOTSWITCH = 0x44;
	/**
	 * Hold
	 */
	const int HOLD2 = 0x45;
	/**
	 * Sound Controller #1
	 */
	const int SOUND_CONTROLLER1 = 0x46;
	/**
	 * Sound Controller #2
	 */
	const int SOUND_CONTROLLER2 = 0x47;
	/**
	 * Sound Controller #3
	 */
	const int SOUND_CONTROLLER3 = 0x48;
	/**
	 * Sound Controller #4
	 */
	const int SOUND_CONTROLLER4 = 0x49;
	/**
	 * Sound Controller #5
	 */
	const int SOUND_CONTROLLER5 = 0x4A;
	/**
	 * Sound Controller #6
	 */
	const int SOUND_CONTROLLER6 = 0x4B;
	/**
	 * Sound Controller #7
	 */
	const int SOUND_CONTROLLER7 = 0x4C;
	/**
	 * Sound Controller #8
	 */
	const int SOUND_CONTROLLER8 = 0x4D;
	/**
	 * Sound Controller #9
	 */
	const int SOUND_CONTROLLER9 = 0x4E;
	/**
	 * Sound Controller #10
	 */
	const int SOUND_CONTROLLER10 = 0x4F;
	/**
	 * General Purpose Controller #5
	 */
	const int GENERAL_PURPOSE_CONTROLLER5 = 0x50;
	/**
	 * General Purpose Controller #6
	 */
	const int GENERAL_PURPOSE_CONTROLLER6 = 0x51;
	/**
	 * General Purpose Controller #7
	 */
	const int GENERAL_PURPOSE_CONTROLLER7 = 0x52;
	/**
	 * General Purpose Controller #8
	 */
	const int GENERAL_PURPOSE_CONTROLLER8 = 0x53;
	/**
	 * Portamento Control
	 */
	const int PORTAMENTO_CONTROL = 0x54;
	/**
	 * Effects Depth #1
	 */
	const int EFFECTS_DEPTH1 = 0x5B;
	/**
	 * Effects Depth #2
	 */
	const int EFFECTS_DEPTH2 = 0x5C;
	/**
	 * Effects Depth #3
	 */
	const int EFFECTS_DEPTH3 = 0x5D;
	/**
	 * Effects Depth #4
	 */
	const int EFFECTS_DEPTH4 = 0x5E;
	/**
	 * Effects Depth #5
	 */
	const int EFFECTS_DEPTH5 = 0x5F;
	/**
	 * Data Increment
	 */
	const int DATA_INCREMENT = 0x60;
	/**
	 * Data Decrement
	 */
	const int DATA_DECREMENT = 0x61;
	/**
	 * Non-registered Parameter Number (least significant bits)
	 */
	const int NON_REGISTERED_PARAMETER_NUMBER_LSB = 0x62;
	/**
	 * Non-registered Parameter Number (most significant bits)
	 */
	const int NON_REGISTERED_PARAMETER_NUMBER_MSB = 0x63;
	/**
	 * Registered Parameter Number (least significant bits)
	 */
	const int REGISTERED_PARAMETER_NUMBER_LSB = 0x64;
	/**
	 * Registered Parameter Number (most significant bits)
	 */
	const int REGISTERED_PARAMETER_NUMBER_MSB = 0x65;

    const int ALL_SOUND_OFF = 0x78;
	const int RESET_ALL_CONTROLLERS = 0x79;
	const int LOCAL_SWITCH = 0x7A;
	const int ALL_NOTES_OFF = 0x7B;
	const int OMNI_MODE_OFF = 0x7C;
	const int OMNI_MODE_ON = 0x7D;
	const int MONO_MODE_ON = 0x7E;
	const int POLY_MODE_ON = 0x7F;



	/**
	 * @ignore
	 */
	private static array $controllerMap = array(
		self::BANK_SELECT => 'Bank Select',
		self::MODULATION => 'Modulation',
		self::BREATH_CONTROLLER => 'Breath Controller',
		self::FOOT_CONTROLLER => 'Foot Controller',
		self::PORTAMENTO_TIME => 'Portamento Time',
		self::DATA_ENTRY => 'Data Entry (most significant bits)',
		self::MAIN_VOLUME => 'Main Volume',
		self::BALANCE => 'Balance',
		self::PAN => 'Pan',
		self::EXPRESSION_CONTROLLER => 'Expression Controller',
		self::EFFECT_CONTROLLER1 => 'Effect Controller #1',
		self::EFFECT_CONTROLLER2 => 'Effect Controller #2',
		self::GENERAL_PURPOSE_CONTROLLER1 => 'General Purpose Controller #1',
		self::GENERAL_PURPOSE_CONTROLLER2 => 'General Purpose Controller #2',
		self::GENERAL_PURPOSE_CONTROLLER3 => 'General Purpose Controller #3',
		self::GENERAL_PURPOSE_CONTROLLER4 => 'General Purpose Controller #4',
		self::LSB0 => 'Bank Select (least significant bits)',
		self::LSB1 => 'Modulation (least significant bits)',
		self::LSB2 => 'Breath Controller (least significant bits)',
		self::LSB4 => 'Foot Controller (least significant bits)',
		self::LSB5 => 'Portamento Time (least significant bits)',
		self::LSB6 => 'Data Entry (least significant bits)',
		self::LSB7 => 'Main Volume (least significant bits)',
		self::LSB8 => 'Balance (least significant bits)',
		self::LSB10 => 'Pan (least significant bits)',
		self::LSB11 => 'Expression Controller (least significant bits)',
		self::LSB12 => 'Effect Controller #1 (least significant bits)',
		self::LSB13 => 'Effect Controller #2 (least significant bits)',
		self::LSB16 => 'General Purpose Controller #1 (least significant bits)',
		self::LSB17 => 'General Purpose Controller #2 (least significant bits)',
		self::LSB18 => 'General Purpose Controller #3 (least significant bits)',
		self::LSB19 => 'General Purpose Controller #4 (least significant bits)',
		self::DAMPER_PEDAL => 'Damper Pedal',
		self::PORTAMENTO => 'Portamento',
		self::SOSTENUTO => 'Sostenuto Pedal',
		self::SOFT_PEDAL => 'Soft Pedal',
		self::LEGATO_FOOTSWITCH => 'Legato Footswitch',
		self::HOLD2 => 'Hold',
		self::SOUND_CONTROLLER1 => 'Sound Controller #1',
		self::SOUND_CONTROLLER2 => 'Sound Controller #2',
		self::SOUND_CONTROLLER3 => 'Sound Controller #3',
		self::SOUND_CONTROLLER4 => 'Sound Controller #4',
		self::SOUND_CONTROLLER5 => 'Sound Controller #5',
		self::SOUND_CONTROLLER6 => 'Sound Controller #6',
		self::SOUND_CONTROLLER7 => 'Sound Controller #7',
		self::SOUND_CONTROLLER8 => 'Sound Controller #8',
		self::SOUND_CONTROLLER9 => 'Sound Controller #9',
		self::SOUND_CONTROLLER10 => 'Sound Controller #10',
		self::GENERAL_PURPOSE_CONTROLLER5 => 'General Purpose Controller #5',
		self::GENERAL_PURPOSE_CONTROLLER6 => 'General Purpose Controller #6',
		self::GENERAL_PURPOSE_CONTROLLER7 => 'General Purpose Controller #7',
		self::GENERAL_PURPOSE_CONTROLLER8 => 'General Purpose Controller #8',
		self::PORTAMENTO_CONTROL => 'Portamento Control',
		self::EFFECTS_DEPTH1 => 'Effects Depth #1',
		self::EFFECTS_DEPTH2 => 'Effects Depth #2',
		self::EFFECTS_DEPTH3 => 'Effects Depth #3',
		self::EFFECTS_DEPTH4 => 'Effects Depth #4',
		self::EFFECTS_DEPTH5 => 'Effects Depth #5',
		self::DATA_INCREMENT => 'Data Increment',
		self::DATA_DECREMENT => 'Data Decrement',
		self::NON_REGISTERED_PARAMETER_NUMBER_LSB => 'Non-registered Parameter Number (least significant bits)',
		self::NON_REGISTERED_PARAMETER_NUMBER_MSB => 'Non-registered Parameter Number (most significant bits)',
		self::REGISTERED_PARAMETER_NUMBER_LSB => 'Registered Parameter Number (least significant bits)',
		self::REGISTERED_PARAMETER_NUMBER_MSB => 'Registered Parameter Number (most significant bits)',
		self::ALL_SOUND_OFF => 'Mute all sound',
		self::RESET_ALL_CONTROLLERS => 'Reset controllers to default value',
		self::LOCAL_SWITCH => 'Toggles internal connections of MIDI devices',
		self::ALL_NOTES_OFF => 'Mute all currently playing notes',
		self::OMNI_MODE_ON => 'Enables Omni mode',
		self::OMNI_MODE_OFF => 'Disables Omni mode',
		self::MONO_MODE_ON => 'Sets device mode to monophonic',
		self::POLY_MODE_ON => 'Sets device mode to polyphonic',
	);

	/**
	 * Gets the description of a controller
	 *
	 * @param int $controller One of the Controller constants
	 * @return string
	 * @throws InvalidArgumentException
	 * @todo  Fix the name of this method
	 */
	public static function getControllerName(int $controller): string {
		if (!isset(self::$controllerMap[$controller])) {
			$ctrl = dechex($controller);
			throw new InvalidArgumentException("Invalid controller \"0x{$ctrl}\"");
		}

		return self::$controllerMap[$controller];
	}
}
