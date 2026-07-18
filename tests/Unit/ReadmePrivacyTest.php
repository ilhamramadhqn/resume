<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ReadmePrivacyTest extends TestCase
{
    public function test_readme_uses_a_placeholder_for_the_admin_email(): void
    {
        $readme = file_get_contents(dirname(__DIR__, 2).'/README.md');

        $this->assertStringContainsString('ADMIN_EMAIL=your-admin@example.com', $readme);
        $this->assertDoesNotMatchRegularExpression('/ADMIN_EMAIL=[^\r\n]*@gmail\.com/i', $readme);
    }
}
