<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Publishes 6 new posts and the improved text of the 9 November 2026 posts (approved by the owner).
 * A post edited since the text was prepared is left alone, and so is a new post whose slug already exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        $author = DB::table('blogs')->orderBy('id')->value('created_by');
        if ($author === null) {
            return; // empty database (tests, fresh install)
        }

        $posts = json_decode(file_get_contents(database_path('data/blogs-2026-12-31.json')), true, 512, JSON_THROW_ON_ERROR);
        foreach ($posts as $post) {
            $oldMd5 = $post['old_md5'] ?? null;
            unset($post['old_md5']);
            $current = DB::table('blogs')->where('slug', $post['slug'])->first();

            if ($oldMd5 !== null) {
                if ($current && md5($current->content) === $oldMd5) {
                    DB::table('blogs')->where('id', $current->id)->update($post + ['updated_at' => now()]);
                }
            } elseif (! $current) {
                DB::table('blogs')->insert($post + [
                    'status' => 'published',
                    'published_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => $author,
                    'author_name' => 'EssenTechs Technical Team',
                    'schema_type' => 'Article',
                ]);
            }
        }
    }

    public function down(): void
    {
        // The old text is in the database backup deploy.sh makes; posts can be unpublished in the admin.
    }
};
