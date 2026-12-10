<?php

namespace App\GraphQL\Mutations;

use App\Models\Post;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final class CreatePost
{
    /** @param array{input: array{title: string, content: string}} $args */
    public function __invoke(mixed $root, array $args, GraphQLContext $context): Post
    {
        return $context->user()->posts()->create($args['input']);
    }
}
