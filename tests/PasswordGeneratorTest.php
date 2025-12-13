<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Qavaliae\Base58PasswordGenerator\PasswordGenerator;

final class PasswordGeneratorTest extends TestCase
{
    private PasswordGenerator $generator;

    protected function setUp(): void
    {
        $this->generator = new PasswordGenerator();
    }

    public function testGenerateReturnsString(): void
    {
        $password = $this->generator->generate(16);
        $this->assertIsString($password);
    }

    public function testGenerateLength(): void
    {
        $bits = 16;
        $password = $this->generator->generate($bits);
        // Base58 encoding expands data, so length should be > bits
        $this->assertGreaterThan($bits, strlen($password));
    }

    public function testGenerateDifferentOutputs(): void
    {
        $password1 = $this->generator->generate(16);
        $password2 = $this->generator->generate(16);
        $this->assertNotEquals($password1, $password2);
    }

    public function testGenerateWithZeroBitsThrows(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Number of bits must be a positive integer");
        $this->generator->generate(0);
    }
}
