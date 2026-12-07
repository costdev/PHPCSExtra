<?php
/**
 * PHPCSExtra, a collection of sniffs and standards for use with PHP_CodeSniffer.
 *
 * @package   PHPCSExtra
 * @copyright 2020 PHPCSExtra Contributors
 * @license   https://opensource.org/licenses/LGPL-3.0 LGPL3
 * @link      https://github.com/PHPCSStandards/PHPCSExtra
 */

namespace PHPCSExtra\Modernize\Sniffs\Numbers;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\Tokens;
use PHPCSUtils\Utils\MessageHelper;
use PHPCSUtils\Utils\Numbers;
use PHPCSUtils\Utils\Parentheses;

/**
 * Forbid the use of the alternative syntax for control structures.
 *
 * @since 1.x.x
 */
final class ExplicitOctalSniff implements Sniff
{

    /**
     * Returns an array of tokens this test wants to listen for.
     *
     * @since 1.x.x
     *
     * @return array<int|string>
     */
    public function register()
    {
        return [\T_LNUMBER];
    }

    /**
     * Processes this test, when one of its tokens is encountered.
     *
     * @since 1.x.x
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

        if (Numbers::isOctalInt($tokens[$stackPtr]['content']) === false) {
            // We're only interested in octals.
            return;
        }

        $numberInfo = Numbers::getCompleteNumber($phpcsFile, $stackPtr);
        if (\stripos($numberInfo['content'], '0o') === 0) {
            // Using explicit octal notation.
            return;
        }

        // Original content preserves padding and PHP 7.4+ underscore support.
        $fixed = '0o' . substr($numberInfo['orig_content'], 1);

        $error = 'Use explicit octal syntax. Found %1$s. Should be %2$s';
        $code  = 'Found';
        $data  = [$numberInfo['orig_content'], $fixed];
        $fix   = null;

        $openParenthesis = Parentheses::getFirstOpener($phpcsFile, $stackPtr);
        if ($openParenthesis !== false) {
            $previousNonEmpty = $phpcsFile->findPrevious(Tokens::$emptyTokens, $openParenthesis - 1, null, true);

            // Function-specific codes allow for targeted exclusion.
            if ($previousNonEmpty !== false
                && $tokens[$previousNonEmpty]['code'] === \T_STRING
                && $tokens[$previousNonEmpty - 1]['code'] !== \T_OBJECT_OPERATOR
            ) {
                $functionName        = strtolower($tokens[$previousNonEmpty]['content']);
                $excludableFunctions = [
                    'chmod',
                    'mkdir',
                    'umask',
                ];

                if (in_array($functionName, $excludableFunctions, true)) {
                    $error  = 'Use explicit octal syntax. Found %1$s in %3$s. Should be %2$s';
                    $code   = MessageHelper::stringToErrorcode($code . 'In' . ucfirst($functionName));
                    $data[] = $functionName;
                    $fix    = $phpcsFile->addFixableError($error, $stackPtr, $code, $data);
                }
            }
        }

        if ($fix === null) {
            $fix = $phpcsFile->addFixableError($error, $stackPtr, $code, $data);
        }

        if ($fix === true) {
            $phpcsFile->fixer->replaceToken($stackPtr, $fixed);
        }

        // Skip past the parts we've already taken into account to prevent double reporting.
        return ($numberInfo['last_token'] + 1);
    }
}
