<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Universal observer — attach to any model via AppServiceProvider.
 *
 * Usage in AppServiceProvider::boot():
 *   User::observe(ModelObserver::class);
 *   Appointment::observe(ModelObserver::class);
 *   HealthMetric::observe(ModelObserver::class);
 */
class ModelObserver
{
    public function created(Model $model): void
    {
        $this->log('created', $model, [], $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $this->log('updated', $model, $model->getOriginal(), $model->getChanges());
    }

    public function deleted(Model $model): void
    {
        $this->log('deleted', $model, $model->getAttributes(), []);
    }

    private function log(string $action, Model $model, array $old, array $new): void
    {
        // Strip password and token fields from logs
        $sensitive = ['password', 'remember_token', 'two_factor_secret'];
        $old = array_diff_key($old, array_flip($sensitive));
        $new = array_diff_key($new, array_flip($sensitive));

        try {
            \DB::table('audit_logs')->insert([
                'user_id'      => Auth::id(),
                'action'       => $action,
                'model_type'   => get_class($model),
                'model_id'     => $model->getKey(),
                'old_values'   => $old ? json_encode($old) : null,
                'new_values'   => $new ? json_encode($new) : null,
                'ip_address'   => Request::ip(),
                'user_agent'   => Request::userAgent(),
                'performed_at' => now(),
            ]);
        } catch (\Throwable) {
            // Never let audit logging break the app
        }
    }
}
