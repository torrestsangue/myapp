<?php

use App\Libraries\JwtService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class JwtServiceTest extends CIUnitTestCase
{
    public function testGenerateAndVerifyJwt(): void
    {
        $jwt = new JwtService();
        $token = $jwt->generate(['uid' => 12, 'role' => 'passager'], 3600);
        $payload = $jwt->verify($token);

        $this->assertIsArray($payload);
        $this->assertSame(12, $payload['uid']);
        $this->assertSame('passager', $payload['role']);
    }

    public function testInvalidJwtIsRejected(): void
    {
        $jwt = new JwtService();
        $payload = $jwt->verify('invalid.token.value');

        $this->assertNull($payload);
    }
}
