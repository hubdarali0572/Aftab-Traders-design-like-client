<?php

if (!function_exists('business_timezone')) {
    /**
     * Timezone used for all voucher/receipt dates shown to users.
     */
    function business_timezone(): string
    {
        return config('app.business_timezone', 'Asia/Karachi');
    }
}

if (!function_exists('business_now')) {
    /**
     * Current date/time in Pakistan Standard Time (Asia/Karachi).
     */
    function business_now(): \Illuminate\Support\Carbon
    {
        return now(business_timezone());
    }
}

if (!function_exists('business_datetime')) {
    /**
     * Format a stored timestamp in Pakistan Standard Time consistently.
     */
    function business_datetime($value, string $format = 'd M Y, h:i A'): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return \Illuminate\Support\Carbon::parse($value)
            ->timezone(business_timezone())
            ->format($format);
    }
}

if (!function_exists('active_class')) {
    function active_class($routeNames, $class = 'active')
    {
        // Make sure $routeNames is an array
        $routeNames = (array) $routeNames;

        foreach ($routeNames as $route) {
            if (request()->routeIs($route)) {
                return $class;
            }
        }

        return '';
    }
}

if (!function_exists('activity_log_record')) {
    /**
     * Extract readable record details from a Spatie activity log entry.
     */
    function activity_log_record(\Spatie\Activitylog\Models\Activity $log): array
    {
        $properties = $log->properties instanceof \Illuminate\Support\Collection
            ? $log->properties
            : collect($log->properties ?? []);

        $attributes = collect($properties->get('attributes', []));
        $old = collect($properties->get('old', []));
        $action = $log->description ?: ($log->event ?? 'updated');

        $record = match ($action) {
            'deleted' => $old,
            'updated' => $attributes->isNotEmpty() ? $attributes : $old,
            default => $attributes,
        };

        if ($record->isEmpty() && $action === 'deleted') {
            $record = collect($properties->except(['ip', 'user_type', 'attributes', 'old']));
        }

        $name = $record->get('name');
        $email = $record->get('email');
        $resource = class_basename($log->subject_type ?? 'Record');

        return [
            'action' => $action,
            'name' => $name ?: '—',
            'email' => $email ?: '—',
            'user_type' => $record->get('user_type') ?: ($properties->get('user_type') ?: '—'),
            'ip' => $properties->get('ip') ?: '—',
            'module' => $log->log_name ?: strtolower($resource),
            'resource' => $resource,
            'resource_id' => $log->subject_id,
            'label' => $name ?: ($resource . ' #' . $log->subject_id),
        ];
    }
}

if (!function_exists('activity_log_action_badge')) {
    function activity_log_action_badge(string $action): string
    {
        return match ($action) {
            'created' => 'admin-badge-success',
            'updated' => 'admin-badge-warning',
            'deleted' => 'admin-badge-danger',
            default => 'admin-badge-secondary',
        };
    }
}
