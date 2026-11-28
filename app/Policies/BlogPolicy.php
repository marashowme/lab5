<?php

namespace App\Policies;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BlogPolicy
{
    public function create(User $user): bool
    {
        return $user->can('createPost');
    }

    public function update(User $user, Blog $blog): Response
    {
        if ($user->can('updatePost')) {
            return Response::allow();
        }

        if ($user->can('updateOwnPost') && (int) $blog->user_id === (int) $user->id) {
            return Response::allow();
        }

        return Response::deny('Редагувати можна лише власні записи.');
    }

    public function delete(User $user, Blog $blog): bool
    {
        return $user->hasRole('admin');
    }
}
