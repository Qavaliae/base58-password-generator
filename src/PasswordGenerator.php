<?php

declare(strict_types=1);

namespace Qavaliae\Base58PasswordGenerator;

use StephenHill\Base58 as Base58Encoder;

class PasswordGenerator
{
    public function __construct(
        private Base58Encoder $base58Encoder = new Base58Encoder()
    ) {}

    /**
     * Generates a random Base58 password
     *
     * @param int $bits Number of random bytes to generate
     * @return string The generated Base58 password
     * @throws \Exception If the number of bits is not positive
     */
    public function generate(int $bits): string
    {
        if ($bits <= 0) {
            throw new \Exception("Number of bits must be a positive integer.");
        }

        $randomBytes = openssl_random_pseudo_bytes($bits);
        return $this->base58Encoder->encode($randomBytes);
    }
}
