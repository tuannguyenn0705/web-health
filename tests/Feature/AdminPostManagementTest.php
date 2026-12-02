<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPostManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard_or_posts(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/posts')->assertRedirect('/login');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'editorial@vitalisjournal.org',
            'password' => bcrypt('Vitalis2026!'),
        ]);

        $response = $this->post('/login', [
            'email' => 'editorial@vitalisjournal.org',
            'password' => 'Vitalis2026!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_bots_filling_honeypot(): void
    {
        $this->post('/login', [
            'email' => 'editorial@vitalisjournal.org',
            'password' => 'Vitalis2026!',
            'website_url_hp' => 'http://spam-bot.com',
        ]);

        $this->assertGuest();
    }

    public function test_authenticated_user_can_view_post_list_and_create_clinical_post(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Sleep Science',
            'slug' => 'sleep-science',
        ]);

        $this->actingAs($user);

        $this->get('/admin/posts')->assertOk();

        $createResponse = $this->post('/admin/posts', [
            'title' => 'Glycine & Slow-Wave Sleep Thermoregulation Trial',
            'type' => 'guide',
            'status' => 'published',
            'category_id' => $category->id,
            'reviewer_name' => 'Dr. Marcus Vance, PhD',
            'reviewer_credentials' => 'Clinical Neurobiology',
            'evidence_grade' => 'A',
            'key_takeaways_text' => "Three grams of pre-bed glycine lowers core body temperature.\nImproves next-day psychomotor vigilance.",
            'clinical_references_text' => 'Glycine ingestion improves subjective sleep quality | Sleep and Biological Rhythms | 2007 | 22293292 | https://pubmed.ncbi.nlm.nih.gov/22293292/',
            'excerpt' => 'Controlled polysomnography evaluation of pre-sleep glycine.',
            'content' => '<p>Detailed clinical protocol and dosing observations.</p>',
        ]);

        $createResponse->assertRedirect('/admin/posts');
        $this->assertDatabaseHas('posts', [
            'title' => 'Glycine & Slow-Wave Sleep Thermoregulation Trial',
            'type' => 'guide',
            'status' => 'published',
            'reviewer_name' => 'Dr. Marcus Vance, PhD',
            'evidence_grade' => 'A',
        ]);
    }

    public function test_authenticated_user_can_upload_inline_image_for_post_content(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $this->actingAs($user);

        $file = UploadedFile::fake()->image('biomarker-chart.png', 800, 600);

        $response = $this->postJson('/admin/posts/upload-image', [
            'image' => $file,
        ]);

        $response->assertOk()
            ->assertJsonStructure(['success', 'url']);
        $this->assertTrue($response->json('success'));
    }

    public function test_client_post_detail_page_renders_reviewer_takeaways_and_references(): void
    {
        $category = Category::create([
            'name' => 'Longevity & Aging',
            'slug' => 'longevity-aging',
        ]);

        $user = User::factory()->create();

        $post = Post::create([
            'title' => 'VO2 Max & Cardiorespiratory Mortality Cohort Synthesis',
            'slug' => 'vo2-max-cardiorespiratory-mortality-cohort-synthesis',
            'excerpt' => 'Higher aerobic capacity correlates with extended healthspan.',
            'content' => '<h2>Zone 2 Calibration</h2><p>Clinical lactate threshold findings.</p><h2>Weekly Volume</h2><p>Protocol structure.</p>',
            'category_id' => $category->id,
            'user_id' => $user->id,
            'type' => 'guide',
            'reviewer_name' => 'Dr. Clara Sterling, MD, MPH',
            'reviewer_credentials' => 'Board-Certified Internal Medicine',
            'evidence_grade' => 'A',
            'key_takeaways' => [
                'VO2 max shows a strong inverse relationship with all-cause mortality.',
            ],
            'clinical_references' => [
                [
                    'title' => 'Cardiorespiratory Fitness and Long-term Mortality',
                    'journal' => 'JAMA Network Open',
                    'year' => '2018',
                    'pmid' => '30646022',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/30646022/',
                ],
            ],
            'status' => 'published',
            'published_at' => now(),
        ]);

        Post::create([
            'title' => 'Zone 2 Lactate Clearance Protocol',
            'slug' => 'zone-2-lactate-clearance-protocol',
            'excerpt' => 'Supporting aerobic guide',
            'content' => '<p>Related clinical article</p>',
            'category_id' => $category->id,
            'user_id' => $user->id,
            'type' => 'news',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get('/posts/'.$post->slug);

        $response->assertOk();
        $response->assertSee('VO2 Max & Cardiorespiratory Mortality Cohort Synthesis');
        $response->assertSee('Dr. Clara Sterling, MD, MPH');
        $response->assertSee('Key Clinical Takeaways');
        $response->assertSee('PMID: 30646022');
        $response->assertSee('Related Articles');
        $response->assertSee('Zone 2 Lactate Clearance Protocol');
    }

    public function test_admin_post_create_and_edit_views_render_quill_editor(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $category = Category::create([
            'name' => 'Metabolic Health',
            'slug' => 'metabolic-health',
        ]);

        $post = Post::create([
            'title' => 'Postprandial Walking & Glucose Clearance',
            'slug' => 'postprandial-walking-glucose-clearance',
            'excerpt' => 'Ten-minute post-meal walking protocol',
            'content' => '<p>Detailed GLUT4 translocation mechanism...</p>',
            'category_id' => $category->id,
            'user_id' => $user->id,
            'type' => 'guide',
            'status' => 'draft',
        ]);

        $createResponse = $this->get('/admin/posts/create');
        $createResponse->assertOk();
        $createResponse->assertSee('quill.js');
        $createResponse->assertSee('quillEditorContainer');

        $editResponse = $this->get('/admin/posts/'.$post->id.'/edit');
        $editResponse->assertOk();
        $editResponse->assertSee('quill.js');
        $editResponse->assertSee('Detailed GLUT4 translocation mechanism...');
    }
}
