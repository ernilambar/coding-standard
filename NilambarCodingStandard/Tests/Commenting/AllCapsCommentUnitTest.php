<?php
/**
 * Unit tests for AllCapsCommentSniff
 *
 * @package Nilambar_Coding_Standard
 */

namespace NilambarCodingStandard\Tests\Commenting;

use NilambarCodingStandard\Tests\AbstractSniffUnitTest;

/**
 * Unit tests for AllCapsCommentSniff.
 *
 * @since 1.0.0
 */
final class AllCapsCommentUnitTest extends AbstractSniffUnitTest {

	/**
	 * Returns the lines where errors should occur.
	 *
	 * @since 1.0.0
	 *
	 * @return array<int, array<int, string>>
	 */
	public function getErrorList() {
		return array();
	}

	/**
	 * Returns the lines where warnings should occur.
	 *
	 * @since 1.0.0
	 *
	 * @return array<int, array<int, string>>
	 */
	public function getWarningList() {
		return array(
			3  => 1,
			6  => 1,
			20 => 1,
			24 => 1,
			26 => 1,
			29 => 1,
			35 => 1,
			36 => 1,
			71 => 1,
		);
	}

}
