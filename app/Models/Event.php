<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'venue',
        'status',
        'expected_participants',
        'category_id',
        'department_id',
        'created_by',
    ];

    protected static function booted()
    {
        static::created(function (Event $event) {
            // Create a default schedule entry so the event appears in Schedules
            $event->schedules()->create([
                'activity_name' => $event->title,
                'start_time' => $event->time,
                'end_time' => null,
            ]);
        });

        static::retrieved(function (Event $event) {
            $date = $event->date;
            if (!$date) {
                return;
            }
            $time = $event->time ?: '00:00:00';
            $dt = Carbon::parse($date.' '.$time);
            if ($event->status === 'upcoming' && $dt->isPast()) {
                $event->updateQuietly(['status' => 'completed']);
            }
        });
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function reports()
    {
        return $this->hasMany(EventReport::class);
    }
}
