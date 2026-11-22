<?php
/**
 * PHPCSExtra, a collection of sniffs and standards for use with PHP_CodeSniffer.
 *
 * @package   PHPCSExtra
 * @copyright 2020 PHPCSExtra Contributors
 * @license   https://opensource.org/licenses/LGPL-3.0 LGPL3
 * @link      https://github.com/PHPCSStandards/PHPCSExtra
 */

namespace PHPCSExtra\Universal\Tests\ControlStructures;

use PHP_CodeSniffer\Tests\Standards\AbstractSniffTestCase;

/**
 * Unit test class for the DisallowNonDecimalIntegersInDeclare sniff.
 *
 * @covers PHPCSExtra\Universal\Sniffs\ControlStructures\DisallowNonDecimalIntegersInDeclareSniff
 *
 * @since 1.0.0
 */
final class DisallowNonDecimalIntegersInDeclareUnitTest extends AbstractSniffTestCase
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
        if ($testFile !== 'DisallowNonDecimalIntegersInDeclareUnitTest.1.inc') {
            return [];
        }

        return [
            '82'  => 1,
            '83'  => 1,
            '84'  => 1,
            '85'  => 1,
            '86'  => 1,
            '87'  => 1,
            '88'  => 1,
            '89'  => 1,
            '90'  => 1,

            '93'  => 1,
            '94'  => 1,
            '95'  => 1,
            '96'  => 1,
            '97'  => 2,
            '98'  => 2,
            '99'  => 2,
            '100' => 2,
            '101' => 2,

            '104' => 1,
            '105' => 1,
            '106' => 1,
            '107' => 1,
            '108' => 1,
            '109' => 1,
            '110' => 1,
            '111' => 1,
            '112' => 1,
            '113' => 1,
            '114' => 1,
            '115' => 1,
            '116' => 1,
            '117' => 1,
            '118' => 1,
            '119' => 1,

            '122' => 2,
            '123' => 2,
            '124' => 2,

            '127' => 2,
            '128' => 2,

            '131' => 1,
            '134' => 1,

            '139' => 2,
            '140' => 2,
            '146' => 1,
            '148' => 1,

            '153' => 1,
            '154' => 1,
            '155' => 1,

            '158' => 1,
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
