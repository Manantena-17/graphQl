<?php

namespace App\GraphQL\Queries;

use App\Models\Post;

final class Posts
{
    /** @param array{page?: int, limit?: int} $args */
    public function __invoke(mixed $root, array $args): array
    {
        $page  = max(1, (int) ($args['page'] ?? 1));
        $limit = min(max(1, (int) ($args['limit'] ?? 10)), 50);   // 50 posts maximum

        $paginator = Post::query()->latest('id')->paginate($limit, ['*'], 'page', $page);

        return [
            'data'  => $paginator->items(),
            'total' => $paginator->total(),
            'page'  => $paginator->currentPage(),
            'limit' => $limit,
            'pages' => $paginator->lastPage(),
        ];
    }
}
