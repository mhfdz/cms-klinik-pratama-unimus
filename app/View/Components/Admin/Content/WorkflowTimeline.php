<?php

namespace App\View\Components\Admin\Content;

use App\Enums\ContentWorkflow;
use App\Services\ContentService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class WorkflowTimeline extends Component
{
    /**
     * @var array<int, array<string, string>>
     */
    public array $steps;

    public function __construct(ContentService $contentService, ContentWorkflow $status)
    {
        $this->steps = $contentService->workflowTimeline($status);
    }

    public function render(): View|Closure|string
    {
        return view('components.admin.content.workflow-timeline');
    }
}
