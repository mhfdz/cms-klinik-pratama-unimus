<?php

namespace App\Enums;

enum ContentWorkflow: string
{
    case Idea = 'Idea';
    case Draft = 'Draft';
    case Design = 'Design';
    case Review = 'Review';
    case Revision = 'Revision';
    case ReadyUpload = 'Ready Upload';
    case Scheduled = 'Scheduled';
    case Published = 'Published';

    /**
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Idea => [self::Draft, self::Design],
            self::Draft => [self::Idea, self::Design, self::Review],
            self::Design => [self::Draft, self::Review, self::Revision],
            self::Review => [self::Design, self::Revision, self::ReadyUpload],
            self::Revision => [self::Design, self::Review],
            self::ReadyUpload => [self::Revision, self::Scheduled, self::Published],
            self::Scheduled => [self::Revision, self::ReadyUpload, self::Published],
            self::Published => [self::Revision, self::Scheduled],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return $this === $target || in_array($target, $this->allowedTransitions(), true);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Idea => 'bg-slate-100 text-slate-700 ring-slate-200',
            self::Draft => 'bg-blue-50 text-blue-700 ring-blue-200',
            self::Design => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            self::Review => 'bg-amber-50 text-amber-800 ring-amber-200',
            self::Revision => 'bg-rose-50 text-rose-700 ring-rose-200',
            self::ReadyUpload => 'bg-teal-50 text-teal-700 ring-teal-200',
            self::Scheduled => 'bg-violet-50 text-violet-700 ring-violet-200',
            self::Published => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        };
    }
}
