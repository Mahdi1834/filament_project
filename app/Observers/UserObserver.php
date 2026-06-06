<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{


    public function creating(User $user): void
    {
        $user->ip = request()->ip();
        $user->agent=request()->userAgent();
        dd($user);
    }

    public function updating(User $user): void
    {
        if($user->ip != request()->ip()){
            $user->ip = request()->ip();
        }

        if($user->agent != request()->userAgent()){
            $user->agent=request()->userAgent();
        }
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
