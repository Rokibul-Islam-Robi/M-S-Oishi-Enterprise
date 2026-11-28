<?php
declare(strict_types=1);

class ThemePalette extends BaseModel
{
    protected static string $table = 'theme_palettes';
    protected static string $orderBy = 'sort_order ASC, id ASC';
}
