<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalendarEventRequest;
use App\Services\CalendarService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function __construct(private readonly CalendarService $calendarService)
    {
    }

    public function index(): View
    {
        return view('calendar.index', $this->calendarService->pageData());
    }

    public function events(CalendarEventRequest $request): JsonResponse
    {
        return response()->json($this->calendarService->events($request->validated()));
    }
}
