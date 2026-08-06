<?php

namespace App\View\Components\Admin\Content;

use App\Enums\ContentWorkflow;
use App\Services\ContentService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusBadge extends Component
{
    public string $label;

    public string $classes;

    public function __construct(
        ContentService $contentService,
        string|ContentWorkflow $status,
        string $type = 'workflow'
    ) {
        $this->label = $status instanceof ContentWorkflow ? $status->value : $status;
        $this->classes = $contentService->statusBadgeClasses($status, $type);
    }

    public function render(): View|Closure|string
    {
        return view('components.admin.content.status-badge');
    }
}
