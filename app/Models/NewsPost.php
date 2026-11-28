<?php
declare(strict_types=1);

class NewsPost extends BaseModel
{
    protected static string $table = 'news_posts';
    protected static string $orderBy = 'published_date DESC, sort_order ASC, id DESC';
}
