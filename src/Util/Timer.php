<?php

/**
 * @package    Midi
 * @subpackage Util
 * @copyright  © 2009 Tommy Montgomery
 */

namespace Tmont\Midi\Util;

use DomainException;
use RuntimeException;

/**
 * Class for calculating human-usable musical time divisions
 * from the internal MIDI clock ticks
 *
 * @package    Midi
 * @subpackage Util
 */
class Timer {

	/**
	 * The number of ticks per quarter note
	 */
	protected int $timeDivision;

	/**
	 * Storage for triplet division calculations
	 */
	protected array $triplets;

	/**
	 * @param int $timeDivision The number of ticks per quarter note
	 * @throws DomainException
	 */
	public function __construct(int $timeDivision) {
		if ($timeDivision < 1) {
			throw new DomainException('Time division must be greater than zero');
		}

		$this->timeDivision = $timeDivision;
		$this->triplets = array();
	}

	public final function getTimeDivision(): int {
		return $this->timeDivision;
	}

	/**
	 * Gets the number of ticks needed for the specified
	 * note division
	 *
	 * @param float $division The note division
	 */
	protected function getTicksForNoteDivision(float $division): int {
		return (int)floor($this->timeDivision / $division);
	}

	/**
	 * Gets the number of ticks needed for a 64th note
	 *
	 * @uses  Timer::getTicksForNoteDivision()
	 */
	public final function sixtyFourthNote(): int {
		return $this->getTicksForNoteDivision(16);
	}

	/**
	 * Gets the number of ticks needed for a 32nd note
	 *
	 * @uses  Timer::getTicksForNoteDivision()
	 */
	public final function thirtySecondNote(): int {
		return $this->getTicksForNoteDivision(8);
	}

	/**
	 * Gets the number of ticks needed for a sixteenth note
	 *
	 * @uses  Timer::getTicksForNoteDivision()
	 */
	public final function sixteenthNote(): int {
		return $this->getTicksForNoteDivision(4);
	}

	/**
	 * Gets the number of ticks needed for an eighth note
	 *
	 * @uses  Timer::getTicksForNoteDivision()
	 */
	public final function eighthNote(): int {
		return $this->getTicksForNoteDivision(2);
	}

	/**
	 * Gets the number of ticks needed for a quarter note
	 *
	 * @uses  Timer::getTicksForNoteDivision()
	 */
	public final function quarterNote(): int {
		return $this->getTicksForNoteDivision(1);
	}

	/**
	 * Gets the number of ticks needed for a half note
	 *
	 * @uses  Timer::getTicksForNoteDivision()
	 */
	public final function halfNote(): int {
		return $this->getTicksForNoteDivision(.5);
	}

	/**
	 * Gets the number of ticks needed for a whole note
	 *
	 * @uses  Timer::getTicksForNoteDivision()
	 */
	public final function wholeNote(): int {
		return $this->getTicksForNoteDivision(.25);
	}

	/**
	 * Dot-izes the number of ticks
	 */
	public function dot(int $ticks): int {
		return (int)floor($ticks * 1.5);
	}

	/**
	 * Triplet-izes the number of ticks
	 *
	 * @uses  Timer::resolveTriplet()
	 */
	public function triplet(int $ticks): int {
		$tripletTicks = (int)floor($ticks / 3);
		if (isset($this->triplets[$ticks])) {
			if ($this->triplets[$ticks] === $tripletTicks * 2) {
				$tripletTicks = $this->resolveTriplet($ticks);
			} else {
				$this->triplets[$ticks] += $tripletTicks;
			}
		} else {
			$this->triplets[$ticks] = $tripletTicks;
		}

		return $tripletTicks;
	}

	/**
	 * Resolves rounding errors when calculating triplets
	 *
	 * For example, when calculating the number of ticks for
	 * a triplet that should be 100 ticks long, the default
	 * division will be 33, 33 and 33 for each note of the
	 * triplet. That can mess up your calculations later on
	 * since the division is one tick short of what it should
	 * be. This method will solve those rounding errors by
	 * returning the remainder for the third note of the triplet,
	 * e.g. 33, 33 and 34 for a total tick count of 100.
	 *
	 * This function should not be used directly unless you're
	 * trying to calculate a triplet rest. Use triplet()
	 * for actual triplets of notes.
	 *
	 * @throws RuntimeException if the triplet division has not been registered
	 * @uses  Timer::resolveTriplet()
	 */
	public function resolveTriplet(int $ticks): int {
		if (!isset($this->triplets[$ticks])) {
			throw new RuntimeException('This triplet division has not been registered');
		}

		$resolvedTicks = $ticks - $this->triplets[$ticks];
		unset($this->triplets[$ticks]);
		return $resolvedTicks;
	}

	/**
	 * Stoccato-izes the number of ticks
	 */
	public function stoccato(int $ticks): int {
		return (int)floor($ticks * .75);
	}

	/**
	 * un-Stoccato-izes the number of ticks
	 */
	public function unstoccato(int $ticks): int {
		return $ticks - $this->stoccato($ticks);
	}
}
