<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSopTrackingToSubmissionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('submissions')) {
            if (!Schema::hasColumn('submissions', 'sop_code')) {
                Schema::table('submissions', function (Blueprint $table) {
                    $table->string('sop_code', 100)->nullable()->after('tipe_pengajuan');
                });
            }

            if (!Schema::hasColumn('submissions', 'sop_current_step')) {
                Schema::table('submissions', function (Blueprint $table) {
                    $table->unsignedSmallInteger('sop_current_step')->nullable()->after('sop_code');
                });
            }
        }

        if (!Schema::hasTable('submission_sop_histories')) {
            Schema::create('submission_sop_histories', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('submission_id');
                $table->string('sop_code', 100);
                $table->unsignedSmallInteger('step_number');
                $table->string('action', 50);
                $table->string('decision', 50)->nullable();
                $table->unsignedInteger('actor_user_id')->nullable();
                $table->text('notes')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(
                    ['submission_id', 'created_at'],
                    'submission_sop_histories_submission_created_idx'
                );

                $table->index(
                    ['sop_code', 'step_number'],
                    'submission_sop_histories_sop_step_idx'
                );
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('submission_sop_histories');

        if (Schema::hasTable('submissions')) {
            if (Schema::hasColumn('submissions', 'sop_current_step')) {
                Schema::table('submissions', function (Blueprint $table) {
                    $table->dropColumn('sop_current_step');
                });
            }

            if (Schema::hasColumn('submissions', 'sop_code')) {
                Schema::table('submissions', function (Blueprint $table) {
                    $table->dropColumn('sop_code');
                });
            }
        }
    }
}
