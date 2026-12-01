<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorProfileTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function profilePhoto(string $name = 'profile.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );
    }

    private function article(Category $category, Author $author, array $attributes = []): News
    {
        return News::create(array_merge([
            'title' => 'Cooperative profile story',
            'slug' => 'cooperative-profile-story',
            'excerpt' => 'A story about a cooperative.',
            'content' => 'Full article content.',
            'category_id' => $category->id,
            'author_id' => $author->id,
            'author' => $author->name,
            'status' => 'published',
            'image_url' => 'https://example.com/story.jpg',
        ], $attributes));
    }

    public function test_admin_can_create_and_update_author_profiles_and_keep_photo_on_name_only_update(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.authors.store'), [
                'name' => 'Pratik Shrestha',
                'photo' => $this->profilePhoto(),
            ])
            ->assertRedirect(route('admin.authors'));

        $author = Author::query()->where('name', 'Pratik Shrestha')->firstOrFail();
        Storage::disk('public')->assertExists($author->photo_path);
        $category = Category::create(['name' => 'Cooperative News', 'slug' => 'cooperative-news']);
        $article = $this->article($category, $author);

        $this->actingAs($admin)
            ->post(route('admin.authors.update', $author->id), [
                'name' => 'Pratik Kumar Shrestha',
            ])
            ->assertRedirect(route('admin.authors'));

        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'name' => 'Pratik Kumar Shrestha',
            'photo_path' => $author->photo_path,
        ]);
        $this->assertDatabaseHas('news', [
            'id' => $article->id,
            'author' => 'Pratik Kumar Shrestha',
        ]);
        Storage::disk('public')->assertExists($author->photo_path);

        $this->get(route('news.show', $article->slug))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($author->photo_path));
    }

    public function test_author_profile_rejects_non_image_uploads(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.authors'))
            ->post(route('admin.authors.store'), [
                'name' => 'Invalid Photo Author',
                'photo' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.authors'))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('authors', ['name' => 'Invalid Photo Author']);
    }

    public function test_admin_can_assign_an_author_profile_to_a_new_article(): void
    {
        $author = Author::create(['name' => 'Maya Adhikari']);
        $category = Category::create(['name' => 'Cooperative News', 'slug' => 'cooperative-news']);

        $this->actingAs($this->admin())
            ->post(route('admin.articles.store'), [
                'title' => 'A cooperative report',
                'slug' => 'a-cooperative-report',
                'category_id' => $category->id,
                'author_id' => $author->id,
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.articles'));

        $this->assertDatabaseHas('news', [
            'slug' => 'a-cooperative-report',
            'author_id' => $author->id,
            'author' => 'Maya Adhikari',
        ]);
    }

    public function test_public_article_cards_and_article_page_show_author_photo_and_default_avatar(): void
    {
        $category = Category::create(['name' => 'Cooperative News', 'slug' => 'cooperative-news']);
        $author = Author::create([
            'name' => 'Pratik Shrestha',
            'photo_path' => 'authors/pratik-shrestha.jpg',
        ]);
        $article = $this->article($category, $author);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Pratik Shrestha')
            ->assertSee('/storage/authors/pratik-shrestha.jpg');

        $this->get(route('category.show', $category->slug))
            ->assertOk()
            ->assertSee('Pratik Shrestha')
            ->assertSee('/storage/authors/pratik-shrestha.jpg');

        $this->get(route('search', ['q' => 'profile story']))
            ->assertOk()
            ->assertSee('Pratik Shrestha')
            ->assertSee('/storage/authors/pratik-shrestha.jpg');

        $this->get(route('news.show', $article->slug))
            ->assertOk()
            ->assertSee('Pratik Shrestha')
            ->assertSee('/storage/authors/pratik-shrestha.jpg');

        $authorWithoutPhoto = Author::create(['name' => 'Maya Adhikari']);
        $unpicturedArticle = $this->article($category, $authorWithoutPhoto, [
            'title' => 'An article without an author photo',
            'slug' => 'article-without-author-photo',
        ]);

        $this->get(route('news.show', $unpicturedArticle->slug))
            ->assertOk()
            ->assertSee('Maya Adhikari')
            ->assertSee(asset('image/default-author.svg'));
    }

    public function test_users_page_new_user_button_links_to_account_creation(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('New users')
            ->assertSee('href="'.route('admin.settings.admins').'"', false);
    }
}
