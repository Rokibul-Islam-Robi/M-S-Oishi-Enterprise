<?php
declare(strict_types=1);

class Faq extends BaseModel
{
    protected static string $table = 'faqs';
    protected static string $orderBy = 'sort_order ASC, id ASC';
}
