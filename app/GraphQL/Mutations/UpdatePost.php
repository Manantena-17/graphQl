<?php

namespace App\GraphQL\Mutations;

use App\Models\Post;
use GraphQL\Error\Error;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final class UpdatePost
{
    /** @param array{id: string, input: array<string, string>} $args */
    public function __invoke(mixed $root, array $args, GraphQLContext $context): Post
    {
        $post = Post::query()->find($args['id']) ?? throw new Error('Post introuvable.');

        if ((int) $post->user_id !== (int) $context->user()->id) {
            throw new Error('Vous ne pouvez modifier que vos propres posts.');
        }

        $post->update($args['input']);

        return $post->refresh();
    }
}
