<?php

use App\Models\GalleryPhoto;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

/** 左半分が赤、右半分が青のJPEGに、向きと位置情報のExifを付ける */
function jpegWithExif(int $orientation): UploadedFile
{
    $image = imagecreatetruecolor(400, 200);
    imagefilledrectangle($image, 0, 0, 199, 199, imagecolorallocate($image, 255, 0, 0));
    imagefilledrectangle($image, 200, 0, 399, 199, imagecolorallocate($image, 0, 0, 255));
    ob_start();
    imagejpeg($image, null, 95);
    $jpeg = ob_get_clean();

    // IFD0に「向き」とGPS情報への参照、GPS IFDに緯度の南北(N)を置く
    $tiff = "MM\x00\x2A".pack('N', 8)
        .pack('n', 2)
        .pack('nnNnn', 0x0112, 3, 1, $orientation, 0)
        .pack('nnNN', 0x8825, 4, 1, 38)
        .pack('N', 0)
        .pack('n', 1).pack('nnN', 1, 2, 2)."N\x00\x00\x00".pack('N', 0);
    $app1 = "Exif\x00\x00".$tiff;

    return UploadedFile::fake()->createWithContent(
        'photo.jpg',
        substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($app1) + 2).$app1.substr($jpeg, 2),
    );
}

function upload(UploadedFile $file, array $data = [])
{
    return test()->post('/admin/media', ['image' => $file, ...$data]);
}

test('長辺1600pxと480pxのWebPを作り、元のファイルを残さない', function () {
    upload(UploadedFile::fake()->image('photo.png', 3000, 1500), ['alt' => '店内'])
        ->assertSessionHasNoErrors()->assertRedirect('/admin/media');

    $media = Media::sole();
    expect($media->only(['alt', 'width', 'height']))->toBe(['alt' => '店内', 'width' => 1600, 'height' => 800])
        ->and($media->path)->not->toContain('photo')
        ->and(Storage::disk('public')->allFiles())->toHaveCount(2);

    foreach ([$media->path => [1600, 800], $media->thumb_path => [480, 240]] as $path => $size) {
        $info = getimagesizefromstring(Storage::disk('public')->get($path));
        expect([$info[0], $info[1]])->toBe($size)->and($info['mime'])->toBe('image/webp');
    }
});

test('小さな画像は拡大しない', function () {
    upload(UploadedFile::fake()->image('small.jpg', 300, 200))->assertSessionHasNoErrors();

    expect(Media::sole()->only(['width', 'height']))->toBe(['width' => 300, 'height' => 200])
        ->and(Media::sole()->thumbWidth())->toBe(300);
});

test('写真の向きを正しく直し、位置情報を残さない', function (int $orientation, array $size, array $redAt) {
    $file = jpegWithExif($orientation);
    $exif = exif_read_data($file->getPathname());
    expect($exif['Orientation'])->toBe($orientation)->and($exif['GPSLatitudeRef'])->toBe('N');

    upload($file)->assertSessionHasNoErrors();

    $contents = Storage::disk('public')->get(Media::sole()->path);
    $image = imagecreatefromstring($contents);
    $color = imagecolorsforindex($image, imagecolorat($image, ...$redAt));

    expect([imagesx($image), imagesy($image)])->toBe($size)
        ->and($color['red'])->toBeGreaterThan(200)
        ->and($color['blue'])->toBeLessThan(60)
        ->and($contents)->not->toContain('Exif')->not->toContain('EXIF');
})->with([
    'そのまま' => [1, [400, 200], [50, 100]],
    '左右反転' => [2, [400, 200], [350, 100]],
    '180度' => [3, [400, 200], [350, 100]],
    '上下反転' => [4, [400, 200], [50, 100]],
    '転置' => [5, [200, 400], [100, 50]],
    '右に90度' => [6, [200, 400], [100, 50]],
    '反転と回転' => [7, [200, 400], [100, 350]],
    '左に90度' => [8, [200, 400], [100, 350]],
]);

test('透明な部分を保つ', function () {
    $image = imagecreatetruecolor(100, 100);
    imagesavealpha($image, true);
    imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
    ob_start();
    imagepng($image);
    upload(UploadedFile::fake()->createWithContent('logo.png', ob_get_clean()))->assertSessionHasNoErrors();

    $saved = imagecreatefromstring(Storage::disk('public')->get(Media::sole()->path));
    expect(imagecolorsforindex($saved, imagecolorat($saved, 50, 50))['alpha'])->toBe(127);
});

/** 画素を持たず、大きさだけを名乗るPNG */
function pngHeader(int $width, int $height): string
{
    $ihdr = 'IHDR'.pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0);

    return "\x89PNG\r\n\x1a\n".pack('N', 13).$ihdr.pack('N', crc32($ihdr));
}

test('受け付けられないファイルは登録しない', function (Closure $file) {
    upload($file())->assertSessionHasErrors('image');

    $this->assertDatabaseEmpty('media');
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
})->with([
    '画像を装ったPHP' => fn () => UploadedFile::fake()->createWithContent('photo.jpg', '<?php echo 1;'),
    '画像を装ったSVG' => fn () => UploadedFile::fake()->createWithContent('photo.png', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
    'SVG' => fn () => UploadedFile::fake()->createWithContent('photo.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
    'GIF' => fn () => UploadedFile::fake()->image('photo.gif'),
    '10MB超' => fn () => UploadedFile::fake()->image('photo.jpg')->size(10241),
    '長辺6000px超' => fn () => UploadedFile::fake()->createWithContent('photo.png', pngHeader(6001, 100)),
    '2,500万画素超' => fn () => UploadedFile::fake()->createWithContent('photo.png', pngHeader(6000, 4200)),
    '壊れた画像' => fn () => UploadedFile::fake()->createWithContent('photo.png', pngHeader(100, 100)),
]);

test('一覧、選択用の一覧、選択画面からの登録', function () {
    MenuItem::factory()->create(['name' => 'ラテ', 'image_id' => Media::factory()]);

    $this->get('/admin/media')->assertInertia(
        fn (Assert $page) => $page->component('admin/media/Index')->where('media.data.0.usages', ['メニュー「ラテ」']),
    );
    $this->getJson('/admin/media/picker')->assertOk()->assertJsonCount(1, 'data');
    $this->postJson('/admin/media', ['image' => UploadedFile::fake()->image('a.jpg')])
        ->assertCreated()->assertJsonStructure(['id', 'thumb_url', 'alt']);
});

test('画像の説明を編集できる', function () {
    $media = Media::factory()->create();

    $this->put("/admin/media/{$media->id}", ['alt' => '窓際の席'])->assertSessionHasNoErrors();
    expect($media->refresh()->alt)->toBe('窓際の席');
});

test('使っていない画像は、ファイルごと削除できる', function () {
    upload(UploadedFile::fake()->image('photo.jpg'));

    $this->delete('/admin/media/'.Media::sole()->id);

    $this->assertDatabaseEmpty('media');
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

test('使用中の画像は削除できず、使用箇所を伝える', function (Closure $use, string $place) {
    upload(UploadedFile::fake()->image('photo.jpg'));
    $media = Media::sole();
    $use($media);

    $this->delete("/admin/media/{$media->id}")->assertInertiaFlash('toast.type', 'error')
        ->assertInertiaFlash('toast.message', "使用中のため削除できません:{$place}");

    $this->assertModelExists($media);
    expect(Storage::disk('public')->allFiles())->toHaveCount(2);
})->with([
    'メニュー' => [fn (Media $media) => MenuItem::factory()->create(['name' => 'ラテ', 'image_id' => $media->id]), 'メニュー「ラテ」'],
    'ギャラリー' => [fn (Media $media) => GalleryPhoto::factory()->create(['media_id' => $media->id]), 'ギャラリー'],
]);
