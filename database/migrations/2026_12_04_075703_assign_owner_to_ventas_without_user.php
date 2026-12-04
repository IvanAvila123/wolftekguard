<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Each user now only sees the sales they captured. Sales saved without an owner
     * (from before users were tracked) go to the first user, the system's owner.
     */
    public function up(): void
    {
        $duenoId = DB::table('users')->min('id');

        if ($duenoId !== null) {
            DB::table('ventas')->whereNull('user_id')->update(['user_id' => $duenoId]);
        }
    }

    /**
     * The owners stay assigned: there is no way to tell which sales had none.
     */
    public function down(): void
    {
        //
    }
};
