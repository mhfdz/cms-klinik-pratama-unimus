<?php

use App\Enums\ContentWorkflow;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Convert the database-owned enum to an application-owned workflow string.
     */
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table): void {
            $table->string('status', 32)
                ->default(ContentWorkflow::Idea->value)
                ->change();
        });

        foreach ([
            'Ide' => ContentWorkflow::Idea->value,
            'Desain' => ContentWorkflow::Design->value,
            'Revisi' => ContentWorkflow::Revision->value,
            'Siap Upload' => ContentWorkflow::ReadyUpload->value,
        ] as $legacyStatus => $workflow) {
            DB::table('contents')
                ->where('status', $legacyStatus)
                ->update(['status' => $workflow]);
        }
    }

    /**
     * A non-lossy rollback is not possible because the old enum cannot represent new workflow states.
     */
    public function down(): void
    {
        throw new \LogicException('Rolling back the content workflow migration is disabled to protect workflow data.');
    }
};
