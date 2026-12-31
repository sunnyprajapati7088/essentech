<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The 31 December 2026 blog update. */
class BlogRefreshTest extends TestCase
{
    use RefreshDatabase;

    private function runUpdate(): void
    {
        (require database_path('migrations/2026_12_31_120000_publish_new_and_improved_blogs.php'))->up();
    }

    public function test_new_posts_are_published_once_and_edited_posts_are_kept(): void
    {
        $edited = Blog::create(['title' => 'Mine', 'slug' => 'geyser-repair-kochi', 'content' => '<p>My own edit</p>', 'status' => 'published', 'category' => 'general', 'created_by' => 1]);

        $this->runUpdate();
        $this->runUpdate();

        $this->assertSame(7, Blog::count());
        $this->assertSame('<p>My own edit</p>', $edited->fresh()->content);
    }

    public function test_home_cleaning_posts_show_a_cleaning_photo(): void
    {
        foreach (['2-bhk-deep-cleaning-price-kochi' => 'general', 'home-deep-cleaning-checklist-kochi' => 'general'] as $slug => $category) {
            Blog::create(['title' => $slug, 'slug' => $slug, 'content' => '<p>x</p>', 'status' => 'published', 'category' => $category, 'created_by' => 1]);
            $this->get("/blog/$slug")->assertOk()->assertSee('img/cleaning/full-home.webp', false)
                ->assertSee('img/og-home-cleaning.jpg', false)->assertDontSee('img/carousel-1.webp"', false);
        }
        $this->assertFileExists(public_path('img/cleaning/full-home.webp'));

        $other = new Blog(['slug' => 'geyser-repair-kochi', 'category' => 'general']);
        $ac = new Blog(['slug' => 'ac-jet-cleaning-at-home', 'category' => 'ac']);
        $this->assertSame('img/carousel-1.webp', \App\Support\Schema::blogPhoto($other));
        $this->assertSame('img/technician-ac.webp', \App\Support\Schema::blogPhoto($ac));
    }

    public function test_new_posts_open_and_their_internal_links_work(): void
    {
        $posts = collect(json_decode(file_get_contents(database_path('data/blogs-2026-12-31.json')), true));
        Blog::create(['title' => 'Seed', 'slug' => 'seed', 'content' => '<p>x</p>', 'status' => 'published', 'category' => 'ac', 'created_by' => 1]);
        $this->runUpdate();

        foreach ($posts as $post) {
            $this->assertLessThanOrEqual(60, mb_strlen($post['meta_title']), $post['slug']);
            $this->assertLessThanOrEqual(160, mb_strlen($post['meta_description']), $post['slug']);
            if (! isset($post['old_md5'])) {
                $this->get('/blog/' . $post['slug'])->assertOk()->assertSee('"@type": "Question"', false);
            }
            preg_match_all('#href="(/(?!blog/|offers/)[^"]*)"#', $post['content'], $links);
            foreach (array_unique($links[1]) as $link) {
                $this->get($link)->assertOk();
            }
        }
    }
}
