<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

/** Upsert master menggunakan kode bisnis unik, bukan ID auto-increment. */
trait MasterSeederSupport
{
    protected function upsertMaster(string $table, array $rows, array $keys = ['kode']): void
    {
        if ($rows === []) {
            return;
        }

        // Jangan menimpa pembuat atau tanggal pertama kali dibuat.
        $updateColumns = array_values(array_diff(
            array_keys($rows[0]),
            array_merge($keys, ['id', 'useri', 'created_at'])
        ));

        DB::table($table)->upsert($rows, $keys, $updateColumns);
    }
}
