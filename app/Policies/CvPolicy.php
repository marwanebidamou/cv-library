<?php

namespace App\Policies;

use App\User;
use App\Cv;
use Illuminate\Auth\Access\HandlesAuthorization;

class CvPolicy
{
    use HandlesAuthorization;

    //this method called before any other method in this class
    //if before return true the CvPolicy ignore the others an give access
    public function before(User $user,$ability){
        if ($user->is_admin && $ability!='delete'){
            return true;
        }
    }

    /**
     * Determine whether the user can view the cv.
     *
     * @param  \App\User  $user
     * @param  \App\Cv  $cv
     * @return mixed
     */
    public function view(User $user, Cv $cv)
    {
        return true;
    }

    /**
     * Determine whether the user can create cvs.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        echo 'CREATE';
        return true;
    }

    /**
     * Determine whether the user can update the cv.
     *
     * @param  \App\User  $user
     * @param  \App\Cv  $cv
     * @return mixed
     */
    public function update(User $user, Cv $cv)
    {
        return $user->id === $cv->user_id;
    }

    /**
     * Determine whether the user can delete the cv.
     *
     * @param  \App\User  $user
     * @param  \App\Cv  $cv
     * @return mixed
     */
    public function delete(User $user, Cv $cv)
    {
        return $user->id === $cv->user_id;
    }
}
