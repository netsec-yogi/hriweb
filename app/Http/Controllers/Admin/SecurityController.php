<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LoginEvent;
use App\Models\TrustedNetwork;
use App\Models\User;
use App\Notifications\SecurityAlert;
use App\Services\AuditLogger;
use App\Support\IpMatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class SecurityController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Security/Index', [
            'events' => LoginEvent::with('user:id,name')->latest('id')
                ->when($request->query('outcome'), fn ($q, $o) => $q->where('outcome', $o))
                ->paginate(30)->withQueryString()
                ->through(fn ($e) => ['id' => $e->id, 'at' => $e->created_at->toIso8601String(), 'user' => $e->user?->name, 'email' => $e->email, 'outcome' => $e->outcome, 'ip' => $e->ip_address, 'agent' => mb_strimwidth((string) $e->user_agent, 0, 80, '…')]),
            'summary' => LoginEvent::where('created_at', '>', now()->subDays(7))->select('outcome', DB::raw('count(*) as n'))->groupBy('outcome')->pluck('n', 'outcome'),
            'topDeniedIps' => LoginEvent::whereIn('outcome', ['ip_denied', 'failed', 'throttled'])->where('created_at', '>', now()->subDays(7))
                ->select('ip_address', DB::raw('count(*) as n'))->groupBy('ip_address')->orderByDesc('n')->limit(10)->get(),
            'sessions' => $this->sessions(),
            'networks' => TrustedNetwork::with('user:id,name')->orderBy('user_id')->get()
                ->map(fn ($n) => ['id' => $n->id, 'cidr' => $n->cidr, 'label' => $n->label, 'user' => $n->user?->name, 'emergency' => $n->is_emergency, 'expires' => $n->expires_at?->toIso8601String(), 'expired' => $n->expires_at?->isPast() ?? false]),
            'configNetworks' => config('hri.admin_networks'),
            'enforced' => config('hri.enforce_ip_binding'),
            'yourIp' => $request->ip(),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'outcome' => $request->query('outcome'),
        ]);
    }

    public function audit(Request $request): Response
    {
        return Inertia::render('Admin/Security/Audit', [
            'logs' => AuditLog::with('user:id,name')->latest('id')
                ->when($request->query('event'), fn ($q, $e) => $q->where('event', 'like', addcslashes($e, '%_').'%'))
                ->paginate(40)->withQueryString()
                ->through(fn ($l) => ['id' => $l->id, 'at' => $l->created_at->toIso8601String(), 'user' => $l->user?->name, 'event' => $l->event,
                    'subject' => $l->auditable_type ? class_basename($l->auditable_type).' #'.$l->auditable_id : null, 'ip' => $l->ip_address,
                    'old' => $l->old_values, 'new' => $l->new_values]),
            'event' => $request->query('event'),
        ]);
    }

    public function storeNetwork(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cidr' => ['required', 'string', 'max:64', function ($a, $v, $fail) {
                if (! IpMatcher::isValidCidr($v)) {
                    $fail('Enter a single IP or a CIDR range no wider than /8 (IPv4) or /16 (IPv6).');
                }
            }],
            'label' => ['required', 'string', 'max:120'],
            'user_id' => ['nullable', 'exists:users,id'],
            'is_emergency' => ['boolean'],
            'expires_at' => ['nullable', 'date', 'after:now', 'required_if:is_emergency,true'],
            'justification' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
        if (($data['is_emergency'] ?? false) && now()->addHours(72)->lt($data['expires_at'])) {
            return back()->withErrors(['expires_at' => 'Emergency access may last at most 72 hours.']);
        }
        $net = TrustedNetwork::create($data + ['created_by' => $request->user()->id, 'approved_by' => $request->user()->id]);
        $this->audit->log('security.network_added', $net, null, $net->only(['cidr', 'label', 'user_id', 'is_emergency', 'expires_at', 'justification']));
        $this->alert('Trusted network added', ["{$request->user()->name} added {$net->cidr} ({$net->label})".($net->is_emergency ? ' as EMERGENCY access until '.$net->expires_at : ''), 'Justification: '.$net->justification]);

        return back()->with('success', 'Network added.');
    }

    public function destroyNetwork(Request $request, TrustedNetwork $network): RedirectResponse
    {
        $this->audit->log('security.network_removed', $network, $network->only(['cidr', 'label', 'user_id']));
        $network->delete();
        $this->alert('Trusted network removed', ["{$request->user()->name} removed {$network->cidr} ({$network->label})."]);

        return back()->with('success', 'Network removed.');
    }

    public function revokeSession(Request $request, string $id): RedirectResponse
    {
        abort_if($id === $request->session()->getId(), 422, 'Use "Sign out" to end your own session.');
        $row = DB::table('sessions')->where('id', $id)->first();
        abort_unless($row, 404);
        DB::table('sessions')->where('id', $id)->delete();
        $this->audit->log('security.session_revoked', User::find($row->user_id), null, ['ip' => $row->ip_address]);

        return back()->with('success', 'Session ended.');
    }

    private function sessions(): array
    {
        if (config('session.driver') !== 'database') {
            return [];
        }

        return DB::table('sessions')->whereNotNull('user_id')->orderByDesc('last_activity')->limit(100)->get()
            ->map(fn ($s) => ['id' => $s->id, 'user' => User::find($s->user_id)?->name, 'ip' => $s->ip_address,
                'agent' => mb_strimwidth((string) $s->user_agent, 0, 80, '…'), 'last' => date(DATE_ATOM, $s->last_activity),
                'current' => $s->id === request()->session()->getId()])->all();
    }

    private function alert(string $subject, array $lines): void
    {
        $to = config('hri.security.security_alert_email');
        $admins = User::role('security-admin')->get();
        if ($to) {
            Notification::route('mail', $to)->notify(new SecurityAlert($subject, $lines));
        }
        Notification::send($admins, new SecurityAlert($subject, $lines));
    }
}
