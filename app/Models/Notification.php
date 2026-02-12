<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    use HasFactory;

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    /**
     * Relasi ke User (notifiable)
     */
    public function user()
    {
        return $this->morphTo('notifiable');
    }

    /**
     * Scope untuk notifikasi belum dibaca
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope untuk notifikasi sudah dibaca
     */
    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    /**
     * Mark as read
     */
    public function markAsRead()
    {
        if (is_null($this->read_at)) {
            $this->forceFill(['read_at' => $this->freshTimestamp()])->save();
        }
    }

    /**
     * Mark as unread
     */
    public function markAsUnread()
    {
        if (!is_null($this->read_at)) {
            $this->forceFill(['read_at' => null])->save();
        }
    }

    /**
     * Cek apakah sudah dibaca
     */
    public function isRead()
    {
        return $this->read_at !== null;
    }

    /**
     * Cek apakah belum dibaca
     */
    public function isUnread()
    {
        return $this->read_at === null;
    }

    /**
     * Get notification message
     */
    public function getMessageAttribute()
    {
        return $this->data['message'] ?? 'No message';
    }

    /**
     * Get notification type
     */
    public function getTypeAttribute()
    {
        return $this->data['type'] ?? 'info';
    }

    /**
     * Get notification URL
     */
    public function getUrlAttribute()
    {
        return $this->data['url'] ?? '#';
    }

    /**
     * Get icon based on type
     */
    public function getIconAttribute()
    {
        return match($this->type) {
            'success' => 'bi-check-circle',
            'warning' => 'bi-exclamation-triangle',
            'error' => 'bi-x-circle',
            'info' => 'bi-info-circle',
            default => 'bi-bell',
        };
    }

    /**
     * Get badge color based on type
     */
    public function getBadgeColorAttribute()
    {
        return match($this->type) {
            'success' => 'success',
            'warning' => 'warning',
            'error' => 'danger',
            'info' => 'info',
            default => 'primary',
        };
    }
}