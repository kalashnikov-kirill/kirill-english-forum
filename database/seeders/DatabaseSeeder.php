<?php

namespace Database\Seeders;

use Encore\Admin\Auth\Database\{Menu, Permission, Role};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Аккаунт создаётся командой portal:admin, пароля в репозитории нет.
        $role = Role::firstOrCreate(['slug' => 'administrator'], ['name' => 'Администратор']);
        $permission = Permission::updateOrCreate(['slug' => 'forum.manage'], [
            'name' => 'Управление форумом',
            'http_method' => ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE'],
            'http_path' => "/\n/topics*\n/replies*\n/database\n/auth/setting",
        ]);
        $role->permissions()->syncWithoutDetaching([$permission->id]);

        $menu = [
            ['title' => 'Обзор форума', 'icon' => 'fa-dashboard', 'uri' => '/'],
            ['title' => 'Темы', 'icon' => 'fa-comments-o', 'uri' => 'topics'],
            ['title' => 'Ответы', 'icon' => 'fa-reply', 'uri' => 'replies'],
            ['title' => 'База данных', 'icon' => 'fa-database', 'uri' => 'database'],
        ];
        foreach ($menu as $index => $item) {
            Menu::updateOrCreate(['uri' => $item['uri']], $item + ['parent_id' => 0, 'order' => $index + 1]);
        }
        $this->call(ForumSeeder::class);
    }
}
