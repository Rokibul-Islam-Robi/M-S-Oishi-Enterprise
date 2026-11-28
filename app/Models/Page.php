<?php
declare(strict_types=1);

class Page extends BaseModel
{
    protected static string $table = 'pages';
    protected static string $orderBy = 'id DESC';
}
