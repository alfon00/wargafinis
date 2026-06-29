<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $officials = DB::table('kelurahan_officials')
            ->whereNotNull('photo_path')
            ->get(['id', 'photo_path']);

        foreach ($officials as $official) {
            $path = $official->photo_path;

            if (str_starts_with($path, 'avatars/')) {
                $this->clearPhotoPath($official->id);

                continue;
            }

            if (str_starts_with($path, 'http')) {
                continue;
            }

            if (! Storage::disk('public')->exists($path)) {
                $this->clearPhotoPath($official->id);
            }
        }
    }

    public function down(): void
    {
        // Data cleanup cannot be reversed.
    }

    private function clearPhotoPath(int $id): void
    {
        DB::table('kelurahan_officials')
            ->where('id', $id)
            ->update(['photo_path' => null, 'updated_at' => now()]);
    }
};
