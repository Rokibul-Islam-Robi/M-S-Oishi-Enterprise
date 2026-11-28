<?php
declare(strict_types=1);

class User extends BaseModel
{
    protected static string $table = 'users';
    protected static string $orderBy = 'id ASC';
}
