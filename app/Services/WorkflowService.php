<?php

namespace App\Services;

use App\Enums\ContentStatus;
use App\Models\ContentRevision;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WorkflowService
{
    public function __construct(private readonly AuditLogger $audit) {}

    /** Apply a workflow action; enforces the state machine, permissions and separation of duties. */
    public function transition(Model $content, string $action, User $user, ?string $comment = null): Model
    {
        $rule = ContentStatus::transitions()[$action] ?? throw ValidationException::withMessages(['action' => 'Unknown workflow action.']);

        if (! $user->can($rule['permission'])) {
            throw new AuthorizationException('You are not permitted to '.$action.' content.');
        }
        if (! in_array($content->status, $rule['from'], true)) {
            throw ValidationException::withMessages(['action' => "Cannot {$action} content that is {$content->status->label()}."]);
        }
        // Separation of duties: an author may not approve their own work unless explicitly allowed.
        if ($action === 'approve' && $content->owner_id === $user->id && ! $user->can('content.self-approve')) {
            throw new AuthorizationException('Content must be approved by someone other than its author.');
        }
        if ($action === 'reject' && blank($comment)) {
            throw ValidationException::withMessages(['comment' => 'Please explain why the content is being returned.']);
        }

        return DB::transaction(function () use ($content, $action, $rule, $user, $comment) {
            $from = $content->status;
            $content->status = $rule['to'];
            if (in_array($action, ['start_review', 'approve'], true)) {
                $content->reviewer_id = $user->id;
            }
            if ($action === 'publish') {
                $content->published_at = now();
            }
            $content->save();
            $content->reviewComments()->create(['user_id' => $user->id, 'action' => $action, 'body' => $comment]);
            if ($action === 'publish') {
                $this->snapshot($content, $user, 'Published');
            }
            $this->audit->log("content.{$action}", $content, ['status' => $from->value], ['status' => $rule['to']->value]);

            return $content;
        });
    }

    public function snapshot(Model $content, ?User $user, ?string $note = null): ContentRevision
    {
        $next = (int) $content->revisions()->max('version') + 1;

        return $content->revisions()->create([
            'version' => $next,
            'data' => $content->revisionData(),
            'status' => $content->status->value,
            'note' => $note,
            'user_id' => $user?->id,
        ]);
    }

    /** Restore a revision's content as a new draft (never silently republishes). */
    public function rollback(Model $content, ContentRevision $revision, User $user): Model
    {
        abort_unless($revision->revisionable_id === $content->getKey() && $revision->revisionable_type === $content->getMorphClass(), 404);

        return DB::transaction(function () use ($content, $revision, $user) {
            $this->snapshot($content, $user, 'Before rollback to v'.$revision->version);
            $content->forceFill($revision->data);
            $content->status = ContentStatus::Draft;
            $content->save();
            $content->reviewComments()->create(['user_id' => $user->id, 'action' => 'rollback', 'body' => 'Restored version '.$revision->version]);
            $this->audit->log('content.rollback', $content, null, ['version' => $revision->version]);

            return $content;
        });
    }
}
