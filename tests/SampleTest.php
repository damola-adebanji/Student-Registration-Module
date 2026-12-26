<?php

use PHPUnit\Framework\TestCase;

class SampleTest extends TestCase
{
    public function testAdditionWorks(): void
    {
        $this->assertSame(4, 2 + 2);
    }
}