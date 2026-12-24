<?php

namespace App\Models;

use App\Models\Concerns\BelongsToDemoVisitor;
use Carbon\CarbonImmutable;
use Database\Factories\ContactReplyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 管理画面から送った返信。
 *
 * @property int $id
 * @property int $contact_id
 * @property int|null $user_id
 * @property string $author_name 送信時の名前。スタッフを削除しても残る
 * @property string $subject
 * @property string $body
 * @property CarbonImmutable|null $sent_at 空なら未送信または失敗
 * @property string $submission_token 二重送信の防止
 * @property CarbonImmutable $created_at
 * @property-read Contact $contact
 */
#[Fillable(['subject', 'body', 'submission_token'])]
class ContactReply extends Model
{
    use BelongsToDemoVisitor;

    /** @use HasFactory<ContactReplyFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Contact, $this>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function setAuthor(User $user): void
    {
        $this->user_id = $user->id;
        $this->author_name = $user->name;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['sent_at' => 'immutable_datetime', 'created_at' => 'immutable_datetime'];
    }
}
