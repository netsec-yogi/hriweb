<?php

namespace App\Services;

use App\Models\TrustedNetwork;
use App\Models\User;
use App\Support\IpMatcher;

class AdminNetworkPolicy
{
    /** Is this IP inside an institution-wide approved network (config or DB, incl. active emergency grants)? */
    public function allowsInstitution(?string $ip): bool
    {
        if (! config('hri.enforce_ip_binding')) {
            return true;
        }
        $db = TrustedNetwork::query()->whereNull('user_id')->active()->pluck('cidr');

        return IpMatcher::matches($ip, [...config('hri.admin_networks'), ...$db]);
    }

    /**
     * Before sign-in the user is unknown: accept any approved range (institution-wide or personal).
     * allowsUser() then narrows to the specific account immediately after the password step.
     */
    public function allowsAnyApproved(?string $ip): bool
    {
        if (! config('hri.enforce_ip_binding')) {
            return true;
        }

        return $this->allowsInstitution($ip) || IpMatcher::matches($ip, TrustedNetwork::query()->whereNotNull('user_id')->active()->pluck('cidr'));
    }

    /**
     * After login: the user must be inside their personal ranges when they have any;
     * otherwise the institution-wide ranges apply.
     */
    public function allowsUser(User $user, ?string $ip): bool
    {
        if (! config('hri.enforce_ip_binding')) {
            return true;
        }
        $personal = $user->trustedNetworks()->active()->pluck('cidr');
        if ($personal->isNotEmpty()) {
            return IpMatcher::matches($ip, $personal) || $this->allowsInstitutionEmergency($ip);
        }

        return $this->allowsInstitution($ip);
    }

    private function allowsInstitutionEmergency(?string $ip): bool
    {
        return IpMatcher::matches($ip, TrustedNetwork::query()->whereNull('user_id')->where('is_emergency', true)->active()->pluck('cidr'));
    }
}
