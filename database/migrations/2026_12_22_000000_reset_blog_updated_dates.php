<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Every page view used to change blogs.updated_at, so the stored dates are the last
 * visit, not the last edit. Reset them to the publish date; real edits set them again.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('blogs')->get(['id', 'created_at', 'published_at']) as $blog) {
            DB::table('blogs')->where('id', $blog->id)->update([
                'updated_at' => max((string) $blog->created_at, (string) $blog->published_at) ?: null,
            ]);
        }
    }

    public function down(): void
    {
        // The old values were wrong and cannot be restored.
    }
};
