<?php

use App\Enums\NormalizationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bug_reports', function (Blueprint $table): void {
            $table->text('normalized_text')->nullable()->after('ocr_error');
            $table->string('normalization_status')->default(NormalizationStatus::Pending->value)->after('normalized_text');
            $table->text('normalization_error')->nullable()->after('normalization_status');
            $table->string('normalization_model')->nullable()->after('normalization_error');
            $table->timestamp('normalized_at')->nullable()->after('normalization_model');
        });
    }

    public function down(): void
    {
        Schema::table('bug_reports', function (Blueprint $table): void {
            $table->dropColumn([
                'normalized_text',
                'normalization_status',
                'normalization_error',
                'normalization_model',
                'normalized_at',
            ]);
        });
    }
};
