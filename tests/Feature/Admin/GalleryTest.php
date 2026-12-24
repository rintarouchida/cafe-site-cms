<?php

use App\Models\GalleryPhoto;
use App\Models\Media;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->actingAs(User::factory()->create()));

test('写真を末尾に追加し、設定を変え、外せる', function () {
    GalleryPhoto::factory()->create(['sort_order' => 7]);
    $media = Media::factory()->create();

    $this->post('/admin/gallery', ['media_id' => $media->id])->assertSessionHasNoErrors()->assertRedirect('/admin/gallery');
    $photo = GalleryPhoto::where('media_id', $media->id)->sole();
    expect($photo->sort_order)->toBe(8)->and($photo->is_visible)->toBeTrue();

    $this->put("/admin/gallery/{$photo->id}", ['caption' => '朝の光', 'is_visible' => false, 'sort_order' => 1])->assertSessionHasNoErrors();
    $this->get('/admin/gallery')->assertInertia(
        fn (Assert $page) => $page->component('admin/gallery/Index')
            ->where('photos.0.caption', '朝の光')->where('photos.0.is_visible', false),
    );

    $this->delete("/admin/gallery/{$photo->id}");
    $this->assertModelMissing($photo);
    $this->assertModelExists($media);
});

test('同じ画像は2回追加できない', function () {
    $photo = GalleryPhoto::factory()->create();

    $this->post('/admin/gallery', ['media_id' => $photo->media_id])->assertSessionHasErrors('media_id');
    $this->assertDatabaseCount('gallery_photos', 1);
});
