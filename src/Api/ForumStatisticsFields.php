<?php

namespace ErnestDefoe\Respawn\Api;

use Flarum\Api\Schema;

/**
 * The stat counts for the stats footer, on the Forum resource. Nullable on
 * purpose: a failed query renders "—" instead of 0.
 */
class ForumStatisticsFields
{
    public function __construct(private readonly ForumStatistics $stats)
    {
    }

    public function __invoke(): array
    {
        return [
            Schema\Integer::make('respawnPostCount')
                ->nullable()
                ->get(fn () => $this->stats->postCount()),

            Schema\Integer::make('respawnDiscussionCount')
                ->nullable()
                ->get(fn () => $this->stats->discussionCount()),

            Schema\Integer::make('respawnMemberCount')
                ->nullable()
                ->get(fn () => $this->stats->memberCount()),

            Schema\Integer::make('respawnOnlineCount')
                ->nullable()
                ->get(fn () => $this->stats->onlineCount()),
        ];
    }
}
