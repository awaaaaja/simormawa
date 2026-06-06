<?php

namespace Tests\Feature;

use Tests\TestCase;

class AppLocaleConfigurationTest extends TestCase
{
    public function test_application_uses_indonesian_locale_and_jakarta_timezone(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('id', config('app.locale'));
    }
}
