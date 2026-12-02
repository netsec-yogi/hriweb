<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\IpUtils;

final class IpMatcher
{
    /** True when $ip falls inside any of the given CIDRs / single addresses (IPv4 and IPv6). */
    public static function matches(?string $ip, iterable $cidrs): bool
    {
        if ($ip === null || filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }
        foreach ($cidrs as $cidr) {
            if (self::isValidCidr($cidr) && IpUtils::checkIp($ip, $cidr)) {
                return true;
            }
        }

        return false;
    }

    public static function isValidCidr(string $cidr): bool
    {
        [$addr, $bits] = array_pad(explode('/', $cidr, 2), 2, null);
        if (filter_var($addr, FILTER_VALIDATE_IP) === false) {
            return false;
        }
        if ($bits === null) {
            return true;
        }
        $max = str_contains($addr, ':') ? 128 : 32;

        return ctype_digit($bits) && (int) $bits >= 0 && (int) $bits <= $max
            // Refuse "allow everything" ranges: they would silently disable IP binding.
            && (int) $bits >= ($max === 32 ? 8 : 16);
    }
}
