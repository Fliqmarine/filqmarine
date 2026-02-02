<?php

namespace App\Policies;

use App\Models\User;
use App\Models\AirportCode;
use Illuminate\Auth\Access\HandlesAuthorization;

class AirportCodePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->can('view_any_airport::code');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AirportCode  $airportCode
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, AirportCode $airportCode)
    {
        return $user->can('view_airport::code');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->can('create_airport::code');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AirportCode  $airportCode
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, AirportCode $airportCode)
    {
        return $user->can('update_airport::code');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AirportCode  $airportCode
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, AirportCode $airportCode)
    {
        return $user->can('delete_airport::code');
    }

    /**
     * Determine whether the user can bulk delete.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function deleteAny(User $user)
    {
        return $user->can('delete_any_airport::code');
    }

    /**
     * Determine whether the user can permanently delete.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AirportCode  $airportCode
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, AirportCode $airportCode)
    {
        return $user->can('{{ ForceDelete }}');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDeleteAny(User $user)
    {
        return $user->can('{{ ForceDeleteAny }}');
    }

    /**
     * Determine whether the user can restore.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AirportCode  $airportCode
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, AirportCode $airportCode)
    {
        return $user->can('{{ Restore }}');
    }

    /**
     * Determine whether the user can bulk restore.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->can('{{ RestoreAny }}');
    }

    /**
     * Determine whether the user can replicate.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AirportCode  $airportCode
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function replicate(User $user, AirportCode $airportCode)
    {
        return $user->can('{{ Replicate }}');
    }

    /**
     * Determine whether the user can reorder.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function reorder(User $user)
    {
        return $user->can('{{ Reorder }}');
    }

}
