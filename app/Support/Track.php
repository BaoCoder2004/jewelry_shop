<?php
namespace App\Support;
use App\Models\UserEvent;
class Track
{
    public static function log(string $event, $subject = null, array $meta = [])
    {
        UserEvent::create([
            'user_id' => auth()->id(),
            'event' => $event,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject->id ?? null,
            'meta' => $meta,
        ]);
    }
}