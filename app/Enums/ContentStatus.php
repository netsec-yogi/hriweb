<?php

namespace App\Enums;

/** Editorial workflow: Draft → Submitted → Under review → Approved → Published (→ Archived). */
enum ContentStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Approved = 'approved';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted for review',
            self::UnderReview => 'Under review',
            self::Approved => 'Approved',
            self::Published => 'Published',
            self::Archived => 'Archived',
        };
    }

    /**
     * Allowed transitions: action => [from states, to state, permission].
     *
     * @return array<string, array{from: list<self>, to: self, permission: string}>
     */
    public static function transitions(): array
    {
        return [
            'submit' => ['from' => [self::Draft], 'to' => self::Submitted, 'permission' => 'content.edit'],
            'start_review' => ['from' => [self::Submitted], 'to' => self::UnderReview, 'permission' => 'content.review'],
            'approve' => ['from' => [self::UnderReview], 'to' => self::Approved, 'permission' => 'content.review'],
            'reject' => ['from' => [self::Submitted, self::UnderReview, self::Approved], 'to' => self::Draft, 'permission' => 'content.review'],
            'publish' => ['from' => [self::Approved], 'to' => self::Published, 'permission' => 'content.publish'],
            'unpublish' => ['from' => [self::Published], 'to' => self::Draft, 'permission' => 'content.publish'],
            'archive' => ['from' => [self::Draft, self::Published, self::Approved], 'to' => self::Archived, 'permission' => 'content.publish'],
            'restore' => ['from' => [self::Archived], 'to' => self::Draft, 'permission' => 'content.publish'],
        ];
    }
}
