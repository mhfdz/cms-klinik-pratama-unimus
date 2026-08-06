<?php

namespace App\Enums;

enum ActivityType: string
{
    case Content = 'content';
    case Workflow = 'workflow';
    case Upload = 'upload';
    case Design = 'design';
    case System = 'system';

    public function iconPath(): string
    {
        return match ($this) {
            self::Content => 'M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v4h4M9 12h6m-6 4h6',
            self::Workflow => 'M4 12h12m-4-4 4 4-4 4M20 5v14',
            self::Upload => 'M12 16V4m0 0L8 8m4-4 4 4M5 20h14',
            self::Design => 'm4 16 8-8 4 4-8 8H4v-4Zm10-10 2-2 4 4-2 2-4-4Z',
            self::System => 'M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-2.12 2.12-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.04 1.56V20.3h-3v-.08A1.7 1.7 0 0 0 10.66 18.66a1.7 1.7 0 0 0-1.88.34l-.06.06-2.12-2.12.06-.06A1.7 1.7 0 0 0 7 15a1.7 1.7 0 0 0-1.56-1.04H5.3v-3h.14A1.7 1.7 0 0 0 7 9.92a1.7 1.7 0 0 0-.34-1.88l-.06-.06 2.12-2.12.06.06a1.7 1.7 0 0 0 1.88.34A1.7 1.7 0 0 0 11.7 4.7v-.08h3v.08a1.7 1.7 0 0 0 1.04 1.56 1.7 1.7 0 0 0 1.88-.34l.06-.06 2.12 2.12-.06.06A1.7 1.7 0 0 0 19.4 9.92a1.7 1.7 0 0 0 1.56 1.04h.14v3h-.14A1.7 1.7 0 0 0 19.4 15Z',
        };
    }

    public function iconClasses(): string
    {
        return match ($this) {
            self::Content => 'bg-sky-50 text-sky-700 ring-sky-100',
            self::Workflow => 'bg-indigo-50 text-indigo-700 ring-indigo-100',
            self::Upload => 'bg-teal-50 text-teal-700 ring-teal-100',
            self::Design => 'bg-amber-50 text-amber-800 ring-amber-100',
            self::System => 'bg-slate-100 text-slate-700 ring-slate-200',
        };
    }
}
