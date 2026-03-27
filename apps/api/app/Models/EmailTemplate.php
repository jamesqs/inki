<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'key',
        'name',
        'subject',
        'content',
        'variables',
        'description',
        'is_active',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get template by key
     */
    public static function getByKey(string $key): ?self
    {
        return static::where('key', $key)->where('is_active', true)->first();
    }

    /**
     * Render the template with given data
     */
    public function render(array $data): string
    {
        $content = $this->content;

        // Replace variables like {{estate.name}}, {{user.email}}, etc.
        foreach ($data as $key => $value) {
            if (is_object($value)) {
                // Handle objects (like Estate, User)
                foreach (get_object_vars($value) as $prop => $propValue) {
                    if (is_scalar($propValue) || $propValue === null) {
                        $content = str_replace("{{{$key}.{$prop}}}", $propValue ?? '', $content);
                        $content = str_replace("{{" . $key . "." . $prop . "}}", $propValue ?? '', $content);
                    }
                }
            } elseif (is_scalar($value) || $value === null) {
                // Handle scalar values — support both {{key}} and {key} syntax
                $content = str_replace("{{{$key}}}", $value ?? '', $content);
                $content = str_replace("{{" . $key . "}}", $value ?? '', $content);
            }
        }

        return $content;
    }

    /**
     * Render the subject with given data
     */
    public function renderSubject(array $data): string
    {
        $subject = $this->subject;

        foreach ($data as $key => $value) {
            if (is_object($value)) {
                foreach (get_object_vars($value) as $prop => $propValue) {
                    if (is_scalar($propValue) || $propValue === null) {
                        $subject = str_replace("{{{$key}.{$prop}}}", $propValue ?? '', $subject);
                    }
                }
            } elseif (is_scalar($value) || $value === null) {
                $subject = str_replace("{{{$key}}}", $value ?? '', $subject);
                $subject = str_replace("{{" . $key . "}}", $value ?? '', $subject);
            }
        }

        return $subject;
    }
}
