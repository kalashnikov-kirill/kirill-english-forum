<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PortalDatabase
{
    // Показываем связи и статусы. Тексты, почту и пароли не выводим.
    private const TABLES = [
        'topics'      => ['Темы',       ['id', 'user_id', 'category', 'visible', 'locked', 'pinned', 'views']],
        'replies'     => ['Ответы',     ['id', 'topic_id', 'user_id', 'visible']],
        'bookmarks'   => ['Закладки',   ['user_id', 'topic_id', 'created_at']],
        'reply_likes' => ['Отметки',    ['user_id', 'reply_id', 'created_at']],
        'users'       => ['Участники',  ['id', 'created_at']],
    ];

    public function snapshot(): array
    {
        $db = DB::connection();
        $tables = [];
        foreach (self::TABLES as $name => [$label, $columns]) {
            $query = $db->table($name)->select($columns);
            if (in_array('id', $columns, true)) {
                $query->orderByDesc('id');
            } else {
                // У закладок и отметок составной ключ.
                $query->orderByDesc('created_at')->orderByDesc('user_id')->orderByDesc($columns[1]);
            }
            $tables[$name] = [
                'label' => $label,
                'count' => $db->table($name)->count(),
                'fields' => Schema::getColumnListing($name),
                'columns' => $columns,
                'rows' => $query->limit(5)->get(),
            ];
        }
        return [
            'driver' => $db->getDriverName(),
            'database' => $db->getDatabaseName(),
            'tables' => $tables,
        ];
    }
}
