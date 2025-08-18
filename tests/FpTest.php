<?php

namespace Test;

use PHPUnit\Framework\TestCase;
use Closure;

use function Bendamqui\Fp\{
    flow,
    compose,
    pipe
};

class FpTest extends TestCase
{
    public function testPipePassValueTroughFns()
    {
        $this->assertEquals(
            12,
            pipe(3, $this->add(3), $this->multiply(2))
        );
    }

    public function testFlowReturnAClosure() {
        $this->assertInstanceOf(Closure::class, flow($this->add(1)));
    }

    public function testFlowAppliesMultipleFunctions()
    {
        $result = flow(
            $this->add(0),
            $this->add(1)
        )(2);
        $this->assertEquals(3, $result);
    }

    public function testComposeAppliesMultipleFunctions()
    {
        $result = compose(
            $this->add(0),
            $this->add(1)
        )(2);
        $this->assertEquals(3, $result);
    }

    public function testFlowAppliesFunctionsFromLeftToRight()
    {
        $result = flow(
          $this->add(1),
          $this->multiply(0),
          $this->add(1),
          $this->add(2)
        )(0);

        $this->assertEquals(3, $result);
    }

    public function testComposeAppliesFunctionsFromRightToLeft()
    {
        $result = compose(
            $this->add(2),
            $this->add(1),
            $this->multiply(0),
            $this->add(1)
        )(0);

        $this->assertEquals(3, $result);
    }

    /**
     * @param int $x
     * @return Closure
     */
    public function add(int $x): Closure
    {
        return fn(int $y) => $x + $y;
    }

    /**
     * @param int $x
     * @return Closure
     */
    public function multiply(int $x): Closure
    {
        return fn(int $y) => $x * $y;
    }
}
