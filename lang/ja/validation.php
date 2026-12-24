<?php

return [
    'accepted' => ':attributeが必要です。',
    'after' => ':attributeは:dateより後にしてください。',
    'after_or_equal' => ':attributeは:date以降にしてください。',
    'array' => ':attributeの形式が正しくありません。',
    'between' => [
        'numeric' => ':attributeは:minから:maxまでの値にしてください。',
        'string' => ':attributeは:min文字から:max文字までにしてください。',
    ],
    'boolean' => ':attributeの値が正しくありません。',
    'confirmed' => ':attributeが確認用の入力と一致しません。',
    'date' => ':attributeは正しい日付にしてください。',
    'date_format' => ':attributeの形式が正しくありません。',
    'distinct' => ':attributeが重複しています。',
    'email' => ':attributeは正しいメールアドレスの形式で入力してください。',
    'enum' => '選んだ:attributeが正しくありません。',
    'exists' => '選んだ:attributeが見つかりません。',
    'file' => ':attributeはファイルで指定してください。',
    'integer' => ':attributeは整数で入力してください。',
    'list' => ':attributeの形式が正しくありません。',
    'max' => [
        'file' => ':attributeは10MB以下にしてください。',
        'numeric' => ':attributeは:max以下にしてください。',
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'mimetypes' => ':attributeはJPEG、PNG、WebPのいずれかにしてください。',
    'min' => [
        'numeric' => ':attributeは:min以上にしてください。',
        'string' => ':attributeは:min文字以上で入力してください。',
    ],
    'password' => [
        'letters' => ':attributeには英字を含めてください。',
        'mixed' => ':attributeには英字の大文字と小文字を両方含めてください。',
        'numbers' => ':attributeには数字を含めてください。',
        'symbols' => ':attributeには記号を含めてください。',
        'uncompromised' => 'この:attributeは過去に流出したことがあります。別のものにしてください。',
    ],
    'regex' => ':attributeの形式が正しくありません。',
    'required' => ':attributeを入力してください。',
    'size' => [
        'array' => ':attributeは:size件にしてください。',
    ],
    'string' => ':attributeは文字で入力してください。',
    'unique' => 'この:attributeはすでに登録されています。',
    'uploaded' => ':attributeをアップロードできませんでした。10MB以下か確認してください。',

    'custom' => [
        'date' => [
            'after_or_equal' => ':attributeは今日以降の日付にしてください。',
        ],
        'hours.*.close_time' => [
            'after' => '閉店時刻は開店時刻より後にしてください。',
        ],
        'phone' => [
            'regex' => ':attributeは半角の数字とハイフンなどで入力してください。',
        ],
    ],

    'attributes' => [
        'email' => 'メールアドレス',
        'password' => 'パスワード',
    ],
];
