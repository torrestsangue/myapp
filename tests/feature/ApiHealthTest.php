<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class ApiHealthTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testApiHealthEndpoint(): void
    {
        $result = $this->get('/api/health');
        $result->assertStatus(200);
        $result->assertJSONExactString('{"status":"ok"}');
    }
}
