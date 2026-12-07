<?php
/**
 * PHPCSExtra, a collection of sniffs and standards for use with PHP_CodeSniffer.
 *
 * @package   PHPCSExtra
 * @copyright 2020 PHPCSExtra Contributors
 * @license   https://opensource.org/licenses/LGPL-3.0 LGPL3
 * @link      https://github.com/PHPCSStandards/PHPCSExtra
 */

namespace PHPCSExtra\Modernize\Tests\Numbers;

use PHP_CodeSniffer\Tests\Standards\AbstractSniffTestCase;

/**
 * Unit test class for the ExplicitOctal sniff.
 *
 * @covers PHPCSExtra\Modernize\Sniffs\Numbers\ExplicitOctalSniff
 *
 * @since 1.x.x
 */
final class ExplicitOctalUnitTest extends AbstractSniffTestCase
{

    /**
     * Returns the lines where errors should occur.
     *
     * @param string $testFile The name of the file being tested.
     *
     * @return array<int, int> Key is the line number, value is the number of expected errors.
     */
    public function getErrorList($testFile = '')
    {
        if ($testFile !== 'ExplicitOctalUnitTest.1.inc') {
            return [];
        }

        return [
            // Declarations.
            109 => 2,
            110 => 2,
            111 => 2,
            112 => 1,
            115 => 1,

            // Constant definitions.
            119 => 1,
            120 => 1,
            121 => 1,
            122 => 1,
            123 => 1,
            124 => 1,
            127 => 1,
            128 => 1,
            129 => 1,

            // Variable definitions.
            133 => 1,
            134 => 1,
            135 => 1,
            136 => 1,
            137 => 1,
            138 => 1,
            139 => 1,
            140 => 1,
            141 => 1,

            // Property declarations.
            145 => 1,
            146 => 1,
            147 => 1,

            // Method definitions.
            152 => 1,
            153 => 1,
            154 => 1,
            155 => 1,

            // Function definitions.
            160 => 1,
            161 => 1,
            162 => 1,
            163 => 1,

            // Method/Function calls.
            167 => 1,
            168 => 1,
            169 => 1,
            170 => 1,
            171 => 1,
            172 => 1,

            // If statements.
            175 => 1,

            // Loops.
            180 => 2,
            183 => 2,
            186 => 1,
            191 => 1,
        ];
    }

    /**
     * Returns the lines where warnings should occur.
     *
     * @return array<int, int> Key is the line number, value is the number of expected warnings.
     */
    public function getWarningList()
    {
        return [];
    }
}
