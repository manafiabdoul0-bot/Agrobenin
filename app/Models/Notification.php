<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sender_id',
        'type',
        'title',
        'message',
        'link',
        'icon',
        'color',
        'is_read',
        'read_at',
        'is_global',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_global' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeGlobal($query)
    {
        return $query->where('is_global', true);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId)->orWhere('is_global', true);
    }

    // Accesseurs
    public function getTypeIconAttribute()
    {
        $icons = [
            'info' => 'fas fa-info-circle text-blue-500',
            'success' => 'fas fa-check-circle text-green-500',
            'warning' => 'fas fa-exclamation-triangle text-yellow-500',
            'danger' => 'fas fa-times-circle text-red-500',
        ];
        return $icons[$this->type] ?? $icons['info'];
    }

    public function getTypeColorAttribute()
    {
        $colors = [
            'info' => 'bg-blue-500',
            'success' => 'bg-green-500',
            'warning' => 'bg-yellow-500',
            'danger' => 'bg-red-500',
        ];
        return $colors[$this->type] ?? $colors['info'];
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    // Méthodes
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    // Helpers
    public static function send($userId, $title, $message, $type = 'info', $link = null)
    {
        return static::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'is_read' => false,
            'is_global' => false,
        ]);
    }

    public static function sendGlobal($title, $message, $type = 'info', $link = null)
    {
        return static::create([
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'is_read' => false,
            'is_global' => true,
        ]);
    }

    public static function sendToAll($title, $message, $type = 'info', $link = null)
    {
        $users = User::all();
        foreach ($users as $user) {
            static::send($user->id, $title, $message, $type, $link);
        }
        return true;
    }
}