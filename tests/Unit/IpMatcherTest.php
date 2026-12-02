<?php

namespace Tests\Unit;

use App\Support\IpMatcher;
use PHPUnit\Framework\TestCase;

class IpMatcherTest extends TestCase
{
    public function test_matching(): void
    {
        $this->assertTrue(IpMatcher::matches('10.1.2.3', ['10.1.2.0/24']));
        $this->assertFalse(IpMatcher::matches('10.1.3.3', ['10.1.2.0/24']));
        $this->assertTrue(IpMatcher::matches('2001:db8::5', ['2001:db8::/48']));
        $this->assertFalse(IpMatcher::matches('not-an-ip', ['0.0.0.0/8']));
        $this->assertFalse(IpMatcher::matches(null, ['10.0.0.0/8']));
    }

    public function test_cidr_validation_refuses_catch_all(): void
    {
        $this->assertTrue(IpMatcher::isValidCidr('203.0.113.4'));
        $this->assertTrue(IpMatcher::isValidCidr('203.0.113.0/24'));
        $this->assertFalse(IpMatcher::isValidCidr('0.0.0.0/0'));
        $this->assertFalse(IpMatcher::isValidCidr('10.0.0.0/4'));
        $this->assertFalse(IpMatcher::isValidCidr('::/0'));
        $this->assertFalse(IpMatcher::isValidCidr('10.0.0.0/33'));
        $this->assertFalse(IpMatcher::isValidCidr('example.com'));
    }
}
