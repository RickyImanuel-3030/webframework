<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Faker\Factory as Faker;
use Faker\Generator;
use App\Models\User;
use App\Models\AuthorProfile;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Article;
use App\Models\Video;
use App\Models\Photo;
use App\Models\AdsBanner;
use App\Models\ArticleViewDaily;
use App\Models\Share;
use App\Enums\ArticleStatus;

class ContentSeeder extends Seeder
{
    private const ARTICLE_COUNT = 84;
    private const VIDEO_COUNT = 8;
    private const PHOTO_COUNT = 12;
    private const AD_COUNT = 12;

    public function run(): void
    {
        $faker = Faker::create('id_ID');
        [$editors, , $writers] = $this->seedUsers($faker);
        $categories = $this->seedCategories($faker);
        $tags = $this->seedTags();

        $this->seedArticles($faker, $writers, $editors, $categories, $tags);
        $this->seedVideos($faker);
        $this->seedPhotos($faker);
        $this->seedAds();
        $this->fillMissingMedia();
    }

    private function seedUsers(Generator $faker): array
    {
        $editors = collect();
        for ($i = 1; $i <= 3; $i++) {
            $u = User::query()->updateOrCreate(
                ['email' => "editor{$i}@example.com"],
                [
                    'name' => "Editor {$i}",
                    'password' => Hash::make('Password@12345!'),
                ]
            );
            $u->assignRole('Editor');
            $editors->push($u);
        }

        $reviewers = collect();
        for ($i = 1; $i <= 2; $i++) {
            $u = User::query()->updateOrCreate(
                ['email' => "reviewer{$i}@example.com"],
                [
                    'name' => "Reviewer {$i}",
                    'password' => Hash::make('Password@12345!'),
                ]
            );
            $u->assignRole('Reviewer');
            $reviewers->push($u);
        }

        $writers = collect();
        for ($i = 1; $i <= 5; $i++) {
            $u = User::query()->updateOrCreate(
                ['email' => "wartawan{$i}@example.com"],
                [
                    'name' => "Wartawan {$i}",
                    'password' => Hash::make('Password@12345!'),
                ]
            );
            $u->assignRole('Wartawan');
            $writers->push($u);

            AuthorProfile::query()->updateOrCreate(
                ['user_id' => $u->id],
                [
                    'bio' => $faker->sentence(18),
                    'twitter' => null,
                    'instagram' => null,
                    'website' => null,
                ]
            );
        }

        return [$editors, $reviewers, $writers];
    }

    private function seedCategories(Generator $faker): Collection
    {
        $categories = collect();
        $catNames = ['Nasional', 'Internasional', 'Ekonomi', 'Teknologi', 'Olahraga', 'Hiburan', 'Lifestyle', 'Kesehatan', 'Otomotif', 'Sains'];

        foreach ($catNames as $name) {
            $slug = Str::slug($name);
            $categories->push(Category::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $faker->sentence(10),
                    'is_active' => true,
                ]
            ));
        }

        return $categories;
    }

    private function seedTags(): Collection
    {
        $tags = collect();

        for ($i = 1; $i <= 30; $i++) {
            $name = "Tag Seed {$i}";
            $slug = "tag-seed-{$i}";
            $tags->push(Tag::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            ));
        }

        return $tags;
    }

    private function seedArticles(
        Generator $faker,
        Collection $writers,
        Collection $editors,
        Collection $categories,
        Collection $tags
    ): void {
        $draftCycle = [
            ArticleStatus::Draft,
            ArticleStatus::Submitted,
            ArticleStatus::Review,
            ArticleStatus::Revision,
            ArticleStatus::Archived,
        ];

        for ($i = 1; $i <= self::ARTICLE_COUNT; $i++) {
            $author = $writers->random();
            $editor = $editors->random();
            $category = $categories[($i - 1) % $categories->count()];
            $status = $i <= 66
                ? ArticleStatus::Published
                : $draftCycle[($i - 67) % count($draftCycle)];
            $coverPath = $this->placeholderPath($i);

            $title = $faker->sentence(8);
            $publishedAt = null;
            $seoTitle = null;
            $seoDesc = null;

            if ($status === ArticleStatus::Published) {
                $publishedAt = Carbon::now()->subHours(($i - 1) * 6);
                $seoTitle = $title;
                $seoDesc = $faker->sentence(20);
            } elseif ($status === ArticleStatus::Archived) {
                $publishedAt = Carbon::now()->subDays(20 + $i)->subHours(rand(0, 23));
                $seoTitle = $title;
                $seoDesc = $faker->sentence(20);
            }

            $content = '<p>' . $faker->paragraph(8) . '</p><p>' . $faker->paragraph(6) . '</p><ul><li>' . $faker->sentence(8) . '</li><li>' . $faker->sentence(8) . '</li></ul>';

            $a = Article::query()->updateOrCreate(
                ['slug' => "article-seed-{$i}"],
                [
                    'title' => $title,
                    'excerpt' => $faker->sentence(18),
                    'content_html' => $content,
                    'cover_image_path' => $coverPath,
                    'author_id' => $author->id,
                    'editor_id' => $editor->id,
                    'category_id' => $category->id,
                    'status' => $status,
                    'published_at' => $publishedAt,
                    'reading_time' => rand(2, 8),
                    'view_count' => rand(250, 15000),
                    'share_count' => rand(25, 1200),
                    'is_breaking' => ($status === ArticleStatus::Published) && ($i % 9 === 0 || $i <= 6),
                    'is_featured' => ($status === ArticleStatus::Published) && ($i % 5 === 0 || $i <= 8),
                    'seo_title' => $seoTitle,
                    'seo_desc' => $seoDesc,
                    'canonical_url' => null,
                ]
            );

            $a->tags()->sync($tags->random(rand(2, 5))->pluck('id')->all());

            $this->seedArticleViews($a->id);
            $this->seedArticleShares($a->id);
        }
    }

    private function seedArticleViews(int $articleId): void
    {
        for ($d = 0; $d < 7; $d++) {
            ArticleViewDaily::query()->updateOrCreate(
                [
                    'article_id' => $articleId,
                    'viewed_date' => Carbon::now()->subDays($d)->toDateString(),
                ],
                ['count' => rand(0, 120)]
            );
        }
    }

    private function seedArticleShares(int $articleId): void
    {
        $shareChannels = ['wa', 'fb', 'x', 'telegram'];

        Share::query()->where('article_id', $articleId)->delete();

        $shareN = rand(0, 10);
        for ($s = 0; $s < $shareN; $s++) {
            Share::query()->create([
                'article_id' => $articleId,
                'channel' => $shareChannels[array_rand($shareChannels)],
                'created_at' => Carbon::now()->subDays(rand(0, 7))->subHours(rand(0, 23)),
            ]);
        }
    }

    private function seedVideos(Generator $faker): void
    {
        for ($i = 1; $i <= self::VIDEO_COUNT; $i++) {
            $title = $faker->sentence(6);
            Video::query()->updateOrCreate(
                ['slug' => "video-seed-{$i}"],
                [
                    'title' => $title,
                    'excerpt' => $faker->sentence(16),
                    'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                    'cover_image_path' => $this->placeholderPath($i + 20),
                    'published_at' => Carbon::now()->subDays($i)->subHours(rand(0, 23)),
                    'is_featured' => ($i <= 2),
                ]
            );
        }
    }

    private function seedPhotos(Generator $faker): void
    {
        for ($i = 1; $i <= self::PHOTO_COUNT; $i++) {
            $title = $faker->sentence(6);
            Photo::query()->updateOrCreate(
                ['slug' => "photo-seed-{$i}"],
                [
                    'title' => $title,
                    'excerpt' => $faker->sentence(14),
                    'image_path' => $this->placeholderPath($i),
                    'published_at' => Carbon::now()->subDays(rand(0, 20)),
                    'is_featured' => ($i % 4 === 0),
                ]
            );
        }
    }

    private function seedAds(): void
    {
        $slots = ['header', 'sidebar', 'in_article', 'footer'];

        for ($i = 1; $i <= self::AD_COUNT; $i++) {
            $title = "Banner {$i}";
            AdsBanner::query()->updateOrCreate(
                ['title' => $title],
                [
                    'slot' => $slots[($i - 1) % count($slots)],
                    'image_path' => $this->placeholderPath($i + 40),
                    'target_url' => 'https://example.com',
                    'is_active' => true,
                    'starts_at' => Carbon::now()->subDays(3),
                    'ends_at' => Carbon::now()->addDays(10),
                ]
            );
        }
    }

    private function fillMissingMedia(): void
    {
        Article::query()
            ->where(function ($query) {
                $query->whereNull('cover_image_path')->orWhere('cover_image_path', '');
            })
            ->orderBy('id')
            ->get()
            ->each(function (Article $article, int $index) {
                $article->forceFill([
                    'cover_image_path' => $this->placeholderPath($index + 1),
                ])->save();
            });

        Video::query()
            ->where(function ($query) {
                $query->whereNull('cover_image_path')->orWhere('cover_image_path', '');
            })
            ->orderBy('id')
            ->get()
            ->each(function (Video $video, int $index) {
                $video->forceFill([
                    'cover_image_path' => $this->placeholderPath($index + 11),
                ])->save();
            });

        Photo::query()
            ->where(function ($query) {
                $query->whereNull('image_path')->orWhere('image_path', '');
            })
            ->orderBy('id')
            ->get()
            ->each(function (Photo $photo, int $index) {
                $photo->forceFill([
                    'image_path' => $this->placeholderPath($index + 21),
                ])->save();
            });

        AdsBanner::query()
            ->where(function ($query) {
                $query->whereNull('image_path')->orWhere('image_path', '');
            })
            ->orderBy('id')
            ->get()
            ->each(function (AdsBanner $banner, int $index) {
                $banner->forceFill([
                    'image_path' => $this->placeholderPath($index + 31),
                ])->save();
            });
    }

    private function placeholderPath(int $offset = 1): string
    {
        return 'placeholders/photo-' . (($offset - 1) % 8 + 1) . '.svg';
    }
}
