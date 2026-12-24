<?php

namespace App\Services;

use App\Enums\ContentWorkflow;
use App\Models\Content;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ContentService
{
    /**
     * Get content records with the requested filters applied.
     *
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        return Content::query()
            ->with('user:id,name')
            ->when(
                $filters['search'] ?? null,
                fn ($query, string $search) => $query->where('title', 'like', "%{$search}%")
            )
            ->when(
                $filters['platform'] ?? null,
                fn ($query, string $platform) => $query->where('platform', $platform)
            )
            ->when(
                isset($filters['status']) ? ContentWorkflow::tryFrom($filters['status']) : null,
                fn ($query, ContentWorkflow $workflow) => $query->where('status', $workflow->value)
            )
            ->when(
                $filters['upload_status'] ?? null,
                fn ($query, string $uploadStatus) => $query->where('upload_status', $uploadStatus)
            )
            ->orderByDesc('posting_date')
            ->orderByDesc('posting_time')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Get select options required by the content form.
     *
     * @return array<string, Collection<int, User>|array<int, ContentWorkflow>|ContentWorkflow|array<int, string>>
     */
    public function formOptions(): array
    {
        return [
            'platforms' => Content::PLATFORMS,
            'contentTypes' => Content::CONTENT_TYPES,
            'workflowStatuses' => ContentWorkflow::cases(),
            'defaultWorkflow' => ContentWorkflow::Idea,
            'designStatuses' => Content::DESIGN_STATUSES,
            'uploadStatuses' => Content::UPLOAD_STATUSES,
            'users' => User::query()->orderBy('name')->get(['id', 'name']),
        ];
    }

    /**
     * Get select options required by the content list filters.
     *
     * @return array<string, array<int, ContentWorkflow>|array<int, string>>
     */
    public function filterOptions(): array
    {
        return [
            'platforms' => Content::PLATFORMS,
            'workflowStatuses' => ContentWorkflow::cases(),
            'uploadStatuses' => Content::UPLOAD_STATUSES,
        ];
    }

    /**
     * Create a content record and store its thumbnail when provided.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $thumbnail = null): Content
    {
        $data['status'] = ContentWorkflow::tryFrom((string) ($data['status'] ?? ''))?->value
            ?? ContentWorkflow::Idea->value;

        if ($thumbnail !== null) {
            $data['thumbnail'] = $this->storeThumbnail($thumbnail);
        }

        return Content::query()->create($data);
    }

    /**
     * Update a content record and replace its thumbnail when provided.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Content $content, array $data, ?UploadedFile $thumbnail = null): Content
    {
        $targetWorkflow = ContentWorkflow::tryFrom((string) ($data['status'] ?? ''));

        if ($targetWorkflow === null) {
            throw ValidationException::withMessages([
                'status' => 'Status workflow yang dipilih tidak valid.',
            ]);
        }

        if ($content->status !== null && ! $content->status->canTransitionTo($targetWorkflow)) {
            $allowed = implode(', ', array_map(
                fn (ContentWorkflow $workflow): string => $workflow->value,
                $content->status->allowedTransitions()
            ));

            throw ValidationException::withMessages([
                'status' => sprintf(
                    'Transisi status dari %s ke %s tidak diizinkan. Pilihan yang tersedia: %s.',
                    $content->status->value,
                    $targetWorkflow->value,
                    $allowed
                ),
            ]);
        }

        $data['status'] = $targetWorkflow->value;
        $previousThumbnail = $content->thumbnail;

        if ($thumbnail !== null) {
            $data['thumbnail'] = $this->storeThumbnail($thumbnail);
        }

        $content->update($data);

        if ($thumbnail !== null && $previousThumbnail !== null) {
            Storage::disk('public')->delete($previousThumbnail);
        }

        return $content->refresh();
    }

    /**
     * Delete a content record and its associated thumbnail.
     */
    public function delete(Content $content): void
    {
        if ($content->thumbnail !== null) {
            Storage::disk('public')->delete($content->thumbnail);
        }

        $content->delete();
    }

    /**
     * Get the presentation classes for a workflow or secondary content status.
     */
    public function statusBadgeClasses(string|ContentWorkflow $status, string $type = 'workflow'): string
    {
        if ($type === 'workflow') {
            $workflow = $status instanceof ContentWorkflow ? $status : ContentWorkflow::tryFrom((string) $status);

            return $workflow?->badgeClasses() ?? 'bg-slate-100 text-slate-700 ring-slate-200';
        }

        $secondaryBadges = [
            'design' => [
                'Belum Dikerjakan' => 'bg-slate-100 text-slate-700 ring-slate-200',
                'Sedang Desain' => 'bg-sky-50 text-sky-700 ring-sky-200',
                'Revisi' => 'bg-amber-50 text-amber-800 ring-amber-200',
                'Final' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            ],
            'upload' => [
                'Belum Upload' => 'bg-slate-100 text-slate-700 ring-slate-200',
                'Terjadwal' => 'bg-violet-50 text-violet-700 ring-violet-200',
                'Sudah Upload' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            ],
        ];

        return $secondaryBadges[$type][$status] ?? 'bg-slate-100 text-slate-700 ring-slate-200';
    }

    /**
     * Build visual state for the content workflow timeline.
     *
     * @return array<int, array<string, string>>
     */
    public function workflowTimeline(ContentWorkflow $currentWorkflow): array
    {
        $currentIndex = array_search($currentWorkflow, ContentWorkflow::cases(), true);

        return array_map(
            function (ContentWorkflow $workflow, int $index) use ($currentIndex): array {
                $state = $index < $currentIndex ? 'complete' : ($index === $currentIndex ? 'current' : 'pending');

                return [
                    'label' => $workflow->value,
                    'indicatorClasses' => match ($state) {
                        'complete' => 'bg-emerald-600 text-white ring-emerald-100',
                        'current' => 'bg-indigo-600 text-white ring-indigo-100',
                        default => 'bg-white text-slate-400 ring-slate-200',
                    },
                    'labelClasses' => match ($state) {
                        'complete' => 'text-emerald-700',
                        'current' => 'text-indigo-700',
                        default => 'text-slate-500',
                    },
                    'connectorClasses' => $index < count(ContentWorkflow::cases()) - 1
                        ? ($index < $currentIndex ? 'bg-emerald-200' : 'bg-slate-200')
                        : 'hidden',
                ];
            },
            ContentWorkflow::cases(),
            array_keys(ContentWorkflow::cases())
        );
    }

    private function storeThumbnail(UploadedFile $thumbnail): string
    {
        return $thumbnail->store('contents/thumbnails', 'public');
    }
}
