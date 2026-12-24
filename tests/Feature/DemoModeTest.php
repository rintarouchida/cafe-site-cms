<?php

use App\Enums\ContactStatus;
use App\Enums\UserRole;
use App\Mail\ContactReceived;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\Media;
use App\Models\MenuCategory;
use App\Models\ShopSetting;
use App\Models\User;
use App\Services\PostBodySanitizer;
use App\Support\DemoVisitor;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;

const VISITOR_A = '11111111-1111-4111-8111-111111111111';
const VISITOR_B = '22222222-2222-4222-8222-222222222222';

beforeEach(function () {
    config(['app.demo' => true]);
    Storage::fake('public');
});

/** 指定した閲覧者の問い合わせを、デモの条件を通さずに作る */
function demoContact(?string $visitor, string $name): Contact
{
    $contact = Contact::factory()->create(['name' => $name, 'status' => ContactStatus::New]);
    DB::table('contacts')->where('id', $contact->id)->update(['demo_visitor' => $visitor]);

    return $contact;
}

/** 画面へ渡したデータ。HTMLの中では日本語が符号化されるため、assertSeeでは確かめられない */
function demoProps(TestResponse $response): string
{
    return json_encode($response->assertOk()->viewData('page')['props'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

test('入力なしで、選んだ権限のユーザーとしてログインできる', function (UserRole $role) {
    $user = User::factory()->create(['role' => $role]);

    $this->post("/demo/login/{$role->value}")->assertRedirect('/admin');
    $this->assertAuthenticatedAs($user);
})->with(UserRole::cases());

test('通常の環境では、入力なしのログインも noindex も使わない', function () {
    config(['app.demo' => false]);
    User::factory()->create(['role' => UserRole::Admin]);

    $this->post('/demo/login/admin')->assertNotFound();
    $this->assertGuest();
    $this->get('/login')->assertHeaderMissing('X-Robots-Tag')->assertCookieMissing(DemoVisitor::KEY);
});

test('デモでは noindex を付ける', function () {
    $this->get('/login')->assertHeader('X-Robots-Tag', 'noindex');
});

test('パスワードでのログインと再設定はできない', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/login');
    $this->assertGuest();
    $this->get('/forgot-password')->assertRedirect('/login');
    $this->post('/forgot-password', ['email' => $user->email])->assertRedirect('/login');
    $this->assertDatabaseCount('password_reset_tokens', 0);
});

test('画像の登録と削除、スタッフの変更は、管理者でもできない', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $staff = User::factory()->create(['role' => UserRole::Staff]);
    $media = Media::factory()->create();
    $this->actingAs($admin);

    $this->post('/admin/media')->assertRedirect();
    $this->postJson('/admin/media')->assertForbidden();
    $this->delete("/admin/media/{$media->id}")->assertRedirect();
    $this->post('/admin/users', ['name' => '追加', 'email' => 'new@example.com', 'role' => 'admin'])->assertRedirect();
    $this->put("/admin/users/{$staff->id}", ['name' => '変更', 'email' => $staff->email, 'role' => 'admin'])->assertRedirect();
    $this->delete("/admin/users/{$staff->id}")->assertRedirect();

    $this->assertModelExists($media);
    $this->assertDatabaseCount('users', 2);
    expect($staff->fresh())->name->toBe($staff->name)->role->toBe(UserRole::Staff);
});

test('外部へメールを送らない', function () {
    $this->seed(ShopSeeder::class);
    Mail::to('someone@example.com')->send(new ContactReceived(ShopSetting::query()->firstOrFail()));
    Mail::raw('本文', fn ($message) => $message->to('someone@example.com')->subject('件名'));

    expect(Mail::mailer('array')->getSymfonyTransport()->messages())->toBeEmpty();
});

test('お知らせ本文のリンクは外し、文字は残す', function () {
    expect(app(PostBodySanitizer::class)->sanitize('<p>詳しくは<a href="https://example.com">こちら</a></p>'))
        ->toBe('<p>詳しくはこちら</p>');
});

test('問い合わせは、見本と本人が送った分だけを、一覧と件数に出す', function () {
    demoContact(null, '見本の人');
    demoContact(VISITOR_A, '本人');
    demoContact(VISITOR_B, '他人');
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))->withCookie(DemoVisitor::KEY, VISITOR_A);

    $list = $this->get('/admin/contacts');
    expect(demoProps($list))->toContain('本人')->toContain('見本の人')->not->toContain('他人');

    $dashboard = $this->get('/admin');
    expect(demoProps($dashboard))->toContain('本人')->not->toContain('他人');
    $dashboard->assertInertia(fn ($page) => $page->where('newContactCount', 2));
});

test('他人の問い合わせは、URLを直接指定しても見られず、更新、返信、削除もできない', function () {
    $this->seed(ShopSeeder::class);
    $other = demoContact(VISITOR_B, '他人');
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))->withCookie(DemoVisitor::KEY, VISITOR_A);
    $url = "/admin/contacts/{$other->id}";

    $this->get($url)->assertNotFound();
    $this->put($url, ['status' => 'done', 'note' => '改変'])->assertNotFound();
    $this->post("{$url}/replies", ['subject' => '件名', 'body' => '返信', 'submission_token' => (string) Str::uuid()])->assertNotFound();
    $this->delete($url)->assertNotFound();

    $this->assertDatabaseHas('contacts', ['id' => $other->id, 'status' => 'new']);
    $this->assertDatabaseCount('contact_replies', 0);
});

test('見本の問い合わせへの返信は、書いた本人にだけ見える', function () {
    $this->seed(ShopSeeder::class);
    $sample = demoContact(null, '見本の人');
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));

    $this->withCookie(DemoVisitor::KEY, VISITOR_A)
        ->post("/admin/contacts/{$sample->id}/replies", ['subject' => '件名', 'body' => '本人だけの返信', 'submission_token' => (string) Str::uuid()])
        ->assertRedirect();
    $this->assertDatabaseHas('contact_replies', ['subject' => '件名', 'body' => '本人だけの返信', 'demo_visitor' => VISITOR_A]);

    $url = "/admin/contacts/{$sample->id}";
    expect(demoProps($this->get($url)))->toContain('本人だけの返信');
    expect(demoProps($this->withCookie(DemoVisitor::KEY, VISITOR_B)->get($url)))->not->toContain('本人だけの返信');
    $reply = ContactReply::query()->withoutGlobalScopes()->sole();
    $this->post("{$url}/replies/{$reply->id}/resend")->assertNotFound();
});

test('Cookieがない人や不正な値の人には、見本だけを見せる', function (?string $cookie) {
    demoContact(null, '見本の人');
    demoContact(VISITOR_B, '他人');
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));

    $client = $cookie === null ? $this : $this->withCookie(DemoVisitor::KEY, $cookie);
    expect(demoProps($client->get('/admin/contacts')))->toContain('見本の人')->not->toContain('他人');
})->with([null, 'invalid', '']);

test('暗号化していないCookieで、他人になりすませない', function () {
    demoContact(VISITOR_B, '他人');
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));

    $response = $this->withUnencryptedCookie(DemoVisitor::KEY, VISITOR_B)->get('/admin/contacts');
    expect(demoProps($response))->not->toContain('他人');
});

test('初期化すると、初期データだけに戻る', function () {
    $this->seed(DatabaseSeeder::class);
    $count = fn () => collect(['users', 'contacts', 'contact_replies', 'posts', 'media', 'menu_items', 'gallery_photos', 'special_closures'])
        ->mapWithKeys(fn (string $table) => [$table => DB::table($table)->count()])->all();
    $initial = $count();
    $contact = demoContact(VISITOR_A, '消える人');
    ContactReply::factory()->for($contact)->create();
    MenuCategory::query()->firstOrFail()->update(['name' => '書き換え']);

    $this->artisan('demo:reset')->assertSuccessful();

    expect($count())->toBe($initial);
    $this->assertDatabaseMissing('contacts', ['name' => '消える人']);
    $this->assertDatabaseMissing('menu_categories', ['name' => '書き換え']);
});

test('DEMO_MODE=false では、初期化コマンドを実行してもデータが変わらない', function () {
    config(['app.demo' => false]);
    $this->seed(DatabaseSeeder::class);
    $contact = Contact::factory()->create(['name' => '残る人']);
    $tables = ['users', 'contacts', 'contact_replies', 'posts', 'media', 'menu_categories', 'menu_items', 'shop_settings'];
    $dump = fn () => array_map(fn (string $table) => DB::table($table)->orderBy('id')->get()->toJson(), $tables);
    $before = $dump();

    $this->artisan('demo:reset')->assertFailed();

    expect($dump())->toBe($before);
    $this->assertModelExists($contact);
});

test('制作紹介ページは、架空の店舗と明記し、検索結果に出す', function () {
    $this->seed(ShopSeeder::class);

    $this->get('/works')->assertOk()->assertHeaderMissing('X-Robots-Tag')
        ->assertSee('架空の店舗です')->assertSee(route('login'));
});

test('通常の環境では、制作紹介ページを公開しない', function () {
    config(['app.demo' => false]);
    $this->seed(ShopSeeder::class);

    $this->get('/works')->assertNotFound();
    $this->get('/')->assertOk()->assertDontSee('/works')->assertDontSee('デモサイト');
});
