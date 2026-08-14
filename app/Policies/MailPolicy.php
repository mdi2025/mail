<?php

namespace App\Policies;

use App\Models\Mail;
use App\Models\User;

class MailPolicy
{
    /**
     * Determine whether the user can view the mail.
     */
    public function view(User $user, Mail $mail): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the mail (e.g. toggle starred/read).
     */
    public function update(User $user, Mail $mail): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete the mail.
     */
    public function delete(User $user, Mail $mail): bool
    {
        return true;
    }
}
