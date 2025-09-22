<?php

namespace Modules\Renseignements\Policies;

use App\Renseignement;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RenseignementPolicy
{
    use HandlesAuthorization;


    /**
     * Determine whether the user can view the renseignement.
     *
     * @param  \App\User  $user
     * @param  \App\Renseignement  $renseignement
     * @return mixed
     */
    public function view(User $user, Renseignement $renseignement)
    {
        return true;
    }

    /**
     * Determine whether the user can create renseignements.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasRole('admin') || $user->hasRole('scolarite');
    }

    /**
     * Determine whether the user can update the renseignement.
     *
     * @param  \App\User  $user
     * @param  \App\Renseignement  $renseignement
     * @return mixed
     */
    public function update(User $user, Renseignement $renseignement)
    {
        $first =$user->hasRole('admin') || $user->hasRole('scolarite');
        $second= $user->id === $renseignement->user_id;
        return $first && $second;
    }

    /**
     * Determine whether the user can delete the renseignement.
     *
     * @param  \App\User  $user
     * @param  \App\Renseignement  $renseignement
     * @return mixed
     */
    public function delete(User $user, Renseignement $renseignement)
    {
        $first =$user->hasRole('admin') || $user->hasRole('scolarite');
        $second= $user->id === $renseignement->user_id;
        return $first && $second;
    }
}
