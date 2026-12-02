<?php

namespace Application\Tests;

defined('DS') or exit('No direct script access.');

require_once path('packages').'admin'.DS.'routes.php';

class AdminLoginRateLimitTest extends \PHPUnit_Framework_TestCase
{
    public function testBlocksAfterFiveFailuresDuringFifteenMinuteWindow()
    {
        $this->assertTrue(admin_login_attempts_blocked(5, '2026-11-30 13:00:00', strtotime('2026-11-30 13:14:59')));
        $this->assertFalse(admin_login_attempts_blocked(4, '2026-11-30 13:00:00', strtotime('2026-11-30 13:14:59')));
        $this->assertFalse(admin_login_attempts_blocked(5, '2026-11-30 13:00:00', strtotime('2026-11-30 13:15:00')));
    }

    public function testRateLimitKeyDoesNotStoreRawIpAddress()
    {
        $key = admin_login_rate_limit_key('192.0.2.25');

        $this->assertEquals(64, strlen($key));
        $this->assertNotEquals('192.0.2.25', $key);
        $this->assertEquals($key, admin_login_rate_limit_key('192.0.2.25'));
    }
}
