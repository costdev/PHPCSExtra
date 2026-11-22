<?php

/*
 * Not our targets.
 * These tests are mostly safeguards against tokenizer issues in PHPCS.
 */
class Mirror {
    const declare = 0;

    public $declare = 0;

    function declare() {}

    function useMe() {
        echo self::declare;
        echo parent::declare;
        echo AnotherObject::declare;
        echo $this->declare;
        echo $this->declare();
    }
}

// Invalid PHP, but not our concern. Not our target.
namespace\Sub\declare;
Partially\Qualified\declare;
\Fully\Qualified\declare;

/*
 * OK.
 */

// Different directives.
declare(ticks=0);
declare(ticks=1);

declare(strict_types=0);
declare(strict_types=1);

// Including multiple directives.
declare(ticks=0, strict_types=0);
declare(ticks=1, strict_types=0);
declare(ticks=1, strict_types=1);
declare(ticks=0, strict_types=1);
declare(strict_types=1, ticks=5);

// Including non-integer directives.
declare(encoding='UTF-8', ticks=1, strict_types=0);
declare(ticks=1, encoding='UTF-8', strict_types=1);
declare(ticks=5, strict_types=0, encoding='UTF-8');

// Case.
DECLARE(TICKS=5, ENCODING='UTF-8', STRICT_TYPES=1);
dEcLaRe(tIcKs=5, eNcodInG='UTF-8', sTrIcT_tYpEs=1);

// Block declaration.
declare(ticks=0) {

}
declare(ticks=1) :

enddeclare;

// Whitespace and comments.
declare(strict_types=1,ticks=0);
declare( strict_types = 1, ticks = 0 );
declare(
    /** Docblock */
    /*
     * Block
     */
     strict_types /* Comment */ = 1 /* Comment */,
    // Comment
    ticks = /* Comment */ 1 /* Comment */
    # Comment
);

/*
 * Bad.
 */

// Simple.
declare(strict_types=0x0);
declare(strict_types=0x1);
declare(ticks=00);
declare(ticks=01);
declare(ticks=0o0);
declare(ticks=0o1);
declare(ticks=0b0);
declare(ticks=0b1);
declare(ticks=0x2A);

// Including multiple directives.
declare(ticks=0, strict_types=0x0);
declare(ticks=0x0, strict_types=0);
declare(ticks=1, strict_types=0x1);
declare(ticks=0x1, strict_types=1);
declare(ticks=0x0, strict_types=0x0);
declare(ticks=01, strict_types=00);
declare(ticks=0o1, strict_types=0o1);
declare(ticks=0b1, strict_types=0b1);
declare(strict_types=0x1, ticks=0x5);

// Padded.
declare(strict_types=0x00);
declare(strict_types=0x01);
declare(ticks=0x0000000);
declare(ticks=0x0000001);
declare(ticks=000);
declare(ticks=001);
declare(ticks=000000000);
declare(ticks=000000001);
declare(ticks=0o00);
declare(ticks=0o01);
declare(ticks=0o0000000);
declare(ticks=0o0000001);
declare(ticks=0b00);
declare(ticks=0b01);
declare(ticks=0b0000000);
declare(ticks=0b0000001);

// Including non-integer directives.
declare(encoding='UTF-8', ticks=0x1, strict_types=0x0_0);
declare(ticks=01, encoding='UTF-8', strict_types=0o1);
declare(ticks=0b101, strict_types=0b0, encoding='UTF-8');

// Case.
DECLARE(TICKS=0x5, ENCODING='UTF-8', STRICT_TYPES=0x0_1);
dEcLaRe(tIcKs=0o5, eNcodInG='UTF-8', sTrIcT_tYpEs=0b1);

// Block declaration.
declare(ticks=0x0) {

}
declare(ticks=0b1) :

enddeclare;

// Whitespace and comments.
declare(strict_types=0x1,ticks=00);
declare( strict_types = 0o1, ticks = 0b0 );
declare(
    /** Docblock */
    /*
     * Block
     */
    strict_types /* Comment */ = 0x0_1 /* Comment */,
    // Comment
    ticks = /* Comment */ 0o0_1 /* Comment */
    # Comment
);

// PHP 7.4 underscore suppport.
declare(strict_types=0x0_1);
declare(strict_types=0o0_0);
declare(ticks=0b0_0_1);

// Invalid values.
declare(strict_types=0x2A);
declare(ticks=0xG1);
declare(ticks=0G1);
declare(ticks=0oG1);
declare(ticks=0bG_1);
declare(strict_types=0xG0001);
declare(ticks=0G0001);
declare(ticks=0oG0001);
declare(strict_types=0xG_0_0_0_1);
declare(ticks=0G_0_0_0_1);
declare(ticks=0oG_0_0_0_1);
declare(ticks=0bG0_0_0_1);
