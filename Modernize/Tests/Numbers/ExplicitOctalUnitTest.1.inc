<?php

/*
 * Not our target.
 */

$i = 0;
$i = 0x0;
$i = 0x01;
$i = 0x0_1;
$i = 0b0;
$i = 0b01;
$i = 0b0_1;

/*
 * Good.
 */

// Declarations.
define(strict_types = 0o0, ticks=0o0);
define(strict_types = 0o1, ticks=0o1);
define(strict_types = 0o0_1, ticks=0o0_1);
define(ticks=0o0) {

}
define(ticks=0o1) :
endefine;

// Constant definitions.
const TEST = 0o0;
const TEST = 0o1;
const TEST = 0o0_1;
define('TEST', 0o0);
define('TEST', 0o1);
define('TEST', 0o0_1);

class Test {
    const TEST = 0o0;
    const TEST2 = 0o1;
    const TEST3 = 0o0_1;
}

// Variable definitions.
$i = 0o0;
$i = 0o1;
$i = 0o0_1;
$i['test'] = 0o0;
$i['test'] = 0o1;
$i['test'] = 0o0_1;
$i->test = 0o0;
$i->test = 0o1;
$i->test = 0o0_1;

// Property declarations.
class Test {
    public readonly int $i = 0o0;
    protected readonly int $i2 = 0o1;
    private readonly int $i3 = 0o0_1;
}

// Method definitions.
class Test {
    public function test($i = 0o0) {
        $i = 0o0_0;
        $i = 0o1;
        $i = 0o0_1;
    }
}

// Function definitions.
function test($i = 0o0) {
    $i = 0o0_0;
    $i = 0o1;
    $i = 0o0_1;
}

// Method/Function calls.
$hello->chmod('something', 0o600);
$hello->mkdir('something', 0o755);
$hello->umask(0o777);
chmod('something', 0o600);
mkdir('something', 0o755);
umask(0o777);

// If statements.
if ($i === 0o0) {

}

// Loops.
for ($i == 0o0; $i < 0o12; ++$i) {

}
foreach ([0o0, 0o1] as $i) {

}
while ($i < 0o12) {
    ++$i;
}
do {

} while ($i < 0o12);

/*
 * Bad.
 */

// Declarations.
define($strict_types = 00, ticks=00);
define($strict_types = 01, ticks=01);
define($strict_types = 00_1, ticks=00_1);
define(ticks=00) {

}
define(ticks=01) :
endefine;

// Constant definitions.
const TEST = 00;
const TEST = 01;
const TEST = 00_1;
define('TEST', 00);
define('TEST', 01);
define('TEST', 00_1);

class Test {
    const TEST = 00;
    const TEST2 = 01;
    const TEST3 = 00_1;
}

// Variable definitions.
$i = 00;
$i = 01;
$i = 00_1;
$i['test'] = 00;
$i['test'] = 01;
$i['test'] = 00_1;
$i->test = 00;
$i->test = 01;
$i->test = 00_1;

// Property declarations.
class Test {
    public readonly int $i = 00;
    protected readonly int $i2 = 01;
    private readonly int $i3 = 00_1;
}

// Method definitions.
class Test {
    public function test($i = 00) {
        $i = 00_0;
        $i = 01;
        $i = 00_1;
    }
}

// Function definitions.
function test($i = 00) {
    $i = 00_0;
    $i = 01;
    $i = 00_1;
}

// Method/Function calls.
$hello->chmod('something', 0600);
$hello->mkdir('something', 0755);
$hello->umask(0777);
chmod('something', 0600);
mkdir('something', 0755);
umask(0777);

// If statements.
if ($i === 00) {

}

// Loops.
for ($i == 00; $i < 012; ++$i) {

}
foreach ([00, 01] as $i) {

}
while ($i < 012) {
    ++$i;
}
do {

} while ($i < 012);
