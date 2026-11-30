<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    protected $fillable = [
        'user_id',
        'role_target',
        'type',
        'title',
        'message',
        'link',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function notifyUser(int $userId, string $roleTarget, string $title, string $message, ?string $link = null, string $type = 'info'): self
    {
        return self::create([
            'user_id'     => $userId,
            'role_target' => $roleTarget,
            'type'        => $type,
            'title'       => $title,
            'message'     => $message,
            'link'        => $link,
            'is_read'     => false,
        ]);
    }
}
