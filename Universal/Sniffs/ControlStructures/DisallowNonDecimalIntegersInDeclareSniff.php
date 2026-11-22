<?php
/**
 * PHPCSExtra, a collection of sniffs and standards for use with PHP_CodeSniffer.
 *
 * @package   PHPCSExtra
 * @copyright 2020 PHPCSExtra Contributors
 * @license   https://opensource.org/licenses/LGPL-3.0 LGPL3
 * @link      https://github.com/PHPCSStandards/PHPCSExtra
 */

namespace PHPCSExtra\Universal\Sniffs\ControlStructures;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\Tokens;
use PHPCSUtils\Tokens\Collections;
use PHPCSUtils\Utils\ControlStructures;
use PHPCSUtils\Utils\Numbers;

/**
 * Forbid the use of the alternative syntax for control structures.
 *
 * @since 1.0.0
 */
final class DisallowNonDecimalIntegersInDeclareSniff implements Sniff
{

    /**
     * Name of the metric.
     *
     * @since 1.0.0
     *
     * @var string
     */
    const METRIC_NAME = 'Integers in declare statement are decimal';

    /**
     * Returns an array of tokens this test wants to listen for.
     *
     * @since 1.0.0
     *
     * @return array<int|string>
     */
    public function register()
    {
        return [\T_DECLARE];
    }

    /**
     * Processes this test, when one of its tokens is encountered.
     *
     * @since 1.0.0
     *
     * @param \PHP_CodeSniffer\Files\File $phpcsFile The file being scanned.
     * @param int                         $stackPtr  The position of the current token
     *                                               in the stack passed in $tokens.
     *
     * @return void
     */
    public function process(File $phpcsFile, $stackPtr)
    {
        $tokens = $phpcsFile->getTokens();

        if (isset($tokens[$stackPtr]['parenthesis_opener'], $tokens[$stackPtr]['parenthesis_closer']) === false) {
            // Live coding. Skip.
            return;
        }

        $opener = $tokens[$stackPtr]['parenthesis_opener'];
        $closer = $tokens[$stackPtr]['parenthesis_closer'];
        $i      = $opener;

        while ($i < $closer) {
            $directive = $phpcsFile->findNext(Tokens::$emptyTokens, ($i + 1), $closer, true);
            if ($directive === false || $tokens[$directive]['code'] !== \T_STRING) {
                // Live coding. Skip.
                return;
            }

            $equals = $phpcsFile->findNext(Tokens::$emptyTokens, ($directive + 1), $closer, true);
            if ($equals === false || $tokens[$equals]['code'] !== \T_EQUAL) {
                return;
            }

            $value = $phpcsFile->findNext(Tokens::$emptyTokens, ($equals + 1), $closer, true);
            if ($value === false) {
                return;
            }
            // The next token must be a comma or the closer.
            $closerCheck = $phpcsFile->findNext(Tokens::$emptyTokens, ($value + 1), ($closer + 1), true);
            if ($tokens[$closerCheck]['code'] === \T_COMMA
                || $closerCheck === $closer
            ) {
                // Skip to the delimiting comma or the end.
                $i = $closerCheck;
            } else {
                // Live coding or invalid code. Skip.
                return;
            }

            if ($tokens[$value]['code'] === \T_LNUMBER) {
                $valueContent = $tokens[$value]['content'];

                if (Numbers::isDecimalInt($valueContent) === true) {
                    $phpcsFile->recordMetric($value, self::METRIC_NAME, 'yes');
                } else {
                    $phpcsFile->recordMetric($value, self::METRIC_NAME, 'no');

                    $fixable       = false;
                    $decimalValue  = Numbers::getDecimalValue($valueContent);
                    $directiveName = \strtolower($tokens[$directive]['content']);

                    if ($directiveName !== 'strict_types') {
                        $fixable = true;
                    } elseif ($decimalValue === '1' || $decimalValue === '0') {
                        $fixable = true;
                    }

					$message = 'Non-decimal integers not allowed in declare statements. Found %s.';
					$code = 'Found';
					$data = [$valueContent];

                    if ($fixable === false) {
                        $phpcsFile->addError($message, $value, $code, $data);
                    } else {
                        $fix = $phpcsFile->addFixableError($message, $value, $code, $data);

                        if ($fix === true) {
                            $phpcsFile->fixer->replaceToken($value, $decimalValue);
                        }
                    }
                }
            }
        }
    }
}
