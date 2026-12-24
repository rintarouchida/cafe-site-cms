<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Media;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $images = Media::query()->pluck('id', 'path');
        $authorId = User::query()->where('email', 'staff@example.com')->value('id');

        // 新しい順。[タイトル, スラッグ, 本文, 画像]
        $posts = [
            ['冬限定の抹茶ラテを始めました', 'winter-matcha-latte', '<p>寒い季節に合わせて、温かい<strong>抹茶ラテ</strong>をご用意しました。</p><h2>おすすめの組み合わせ</h2><ul><li><p>プレーンスコーン</p></li><li><p>ベイクドチーズケーキ</p></li></ul><p>なくなり次第、終了します。</p>', 'matcha'],
            ['年末年始の営業について', 'new-year-holidays', '<p>年末年始の営業日は、店舗情報のページでご確認ください。</p><blockquote><p>混み合う時間は、席のご利用を90分までとさせていただきます。</p></blockquote>', null],
            ['珈琲の淹れ方教室を開きます', 'brewing-class', '<p>ご家庭でおいしく淹れるコツをお伝えします。</p><h2>当日の流れ</h2><ol><li><p>豆の選び方</p></li><li><p>挽き方とお湯の温度</p></li><li><p>飲み比べ</p></li></ol>', 'blend'],
            ['チーズケーキの焼き方を見直しました', 'new-cheesecake', '<p>低い温度で時間をかけ、よりなめらかに仕上げました。</p>', 'cheesecake'],
            ['新しい豆が入りました', 'new-beans', '<p>やさしい酸味の豆を、本日のブレンドに加えました。</p>', null],
            ['席の配置を変えました', 'new-layout', '<p>窓際に、お一人で過ごしやすい席を増やしました。</p>', null],
            ['スコーンのジャムが変わりました', 'seasonal-jam', '<p>季節の果物で作った自家製ジャムを添えています。</p>', 'scone'],
            ['お持ち帰りを始めました', 'takeout', '<p>焼き菓子は、箱に入れてお持ち帰りいただけます。</p>', null],
            ['雨の日のお楽しみ', 'rainy-day', '<p>雨の日は、小さな焼き菓子をお付けします。</p>', null],
            ['店内で本をお読みいただけます', 'books', '<p>珈琲や旅の本を棚に並べました。</p>', null],
            ['カフェラテのミルクを選べます', 'milk-options', '<p>牛乳のほかに、豆乳もお選びいただけます。</p>', 'latte'],
            ['開店のごあいさつ', 'opening', '<p>みなさまの日常に、ほっとできる時間をお届けします。</p>', null],
        ];

        // 管理画面は登録順に並ぶため、古いものから登録する
        foreach (array_reverse($posts, true) as $index => [$title, $slug, $body, $image]) {
            $this->create($authorId, $title, $slug, $body, $image ? $images["media/seed-{$image}.webp"] : null, PostStatus::Published)
                ->forceFill(['published_at' => now()->subDays($index * 9 + 1)->setTime(10, 0)])
                ->save();
        }

        $this->create($authorId, '新年のごあいさつ', 'new-year-greeting', '<p>本年もどうぞよろしくお願いいたします。</p>', null, PostStatus::Published)
            ->forceFill(['published_at' => now()->addDays(8)->setTime(10, 0)])
            ->save();

        $this->create($authorId, '春の新メニュー(準備中)', 'spring-menu', '<p>内容を検討しています。</p>', null, PostStatus::Draft);
    }

    private function create(int $authorId, string $title, string $slug, string $body, ?int $imageId, PostStatus $status): Post
    {
        $post = new Post(['title' => $title, 'slug' => $slug, 'body' => $body, 'status' => $status, 'thumbnail_id' => $imageId]);
        $post->user_id = $authorId;
        $post->save();

        return $post;
    }
}
