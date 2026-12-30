<?php
namespace App\Providers;

use App\Models\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Models to be monitored
        $models = [
            \App\Models\Sale::class,
            \App\Models\Purchase::class,
            \App\Models\Customer::class,
            \App\Models\User::class,
            \App\Models\Product::class,
            \App\Models\Supplier::class,
            \App\Models\Purchase_Product::class,
            \App\Models\Sale_Product::class,
            \App\Models\Category::class,
        ];

        foreach ($models as $model) {
            $model::created(function ($model) {
                $this->logActivity('Created', $model);
            });

            $model::updated(function ($model) {
                if ($this->isStatusChangedToCanceled($model)) {
                    $this->logActivity('Returned', $model);
                } elseif (!$this->isUserUpdateDuringLogin($model)) {
                    $this->logActivity('Updated', $model);
                }
            });

            $model::deleted(function ($model) {
                $this->logActivity('Deleted', $model);
            });
        }

        // Log user login events
        \Event::listen(Login::class, function (Login $event) {
            $this->logLogin($event);
        });

        // Log user logout events
        \Event::listen(Logout::class, function (Logout $event) {
            $this->logLogout($event);
        });
    }

    /**
     * Check if the status of the model changed to canceled.
     *
     * @param  object  $model
     * @return bool
     */
    protected function isStatusChangedToCanceled($model)
    {
        // Check if the model has a status field and if it changed from 'confirmed' to 'canceled'
        if ($model instanceof \App\Models\Sale || $model instanceof \App\Models\Purchase) {
            return $model->isDirty('status') && $model->getOriginal('status') === 'confirmed' && $model->status === 'canceled';
        }
        return false;
    }

    /**
     * Check if the update is during user login or logout.
     *
     * @param  object  $model
     * @return bool
     */
    protected function isUserUpdateDuringLogin($model)
    {
        return $model instanceof \App\Models\User && (request()->routeIs('login') || request()->routeIs('logout'));
    }

    /**
     * Log activity for a model.
     *
     * @param  string  $action
     * @param  object  $model
     * @return void
     */
    protected function logActivity($action, $model)
    {
        $userId = Auth::id();
        $ipAddress = request()->ip();
        $details = sprintf('%s %s with ID %d', $action, class_basename($model), $model->id);

        Log::create([
            'user_id' => $userId,
            'action' => $action . ' ' . class_basename($model),
            'details' => $details,
            'ip_address' => $ipAddress,
        ]);
    }

    /**
     * Log user login activity.
     *
     * @param  \Illuminate\Auth\Events\Login  $event
     * @return void
     */
    protected function logLogin(Login $event)
    {
        $user = $event->user;
        $ipAddress = request()->ip();
        $action = 'Login';
        $details = 'User logged in';

        Log::create([
            'user_id' => $user->id,
            'action' => $action,
            'details' => $details,
            'ip_address' => $ipAddress,
        ]);
    }

    /**
     * Log user logout activity.
     *
     * @param  \Illuminate\Auth\Events\Logout  $event
     * @return void
     */
    protected function logLogout(Logout $event)
    {
        $user = $event->user;
        $ipAddress = request()->ip();
        $action = 'Logout';
        $details = 'User logged out';

        Log::create([
            'user_id' => $user->id,
            'action' => $action,
            'details' => $details,
            'ip_address' => $ipAddress,
        ]);
    }
}
