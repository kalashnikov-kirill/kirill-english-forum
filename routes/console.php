<?php

use App\Support\PortalDatabase;
use Encore\Admin\Auth\Database\Administrator;
use Encore\Admin\Auth\Database\Role;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

Artisan::command('portal:db', function () {
    $data = app(PortalDatabase::class)->snapshot();
    $this->line('Laravel '.app()->version().' / PHP '.PHP_VERSION);
    $this->line(strtoupper($data['driver']).'  '.$data['database']);
    foreach ($data['tables'] as $name => $table) {
        $this->line($name.'  ('.$table['count'].')');
        if ($table['count']) {
            $this->table($table['columns'], $table['rows']->map(fn ($row) => (array)$row)->all());
        }
    }
})->purpose('Показать активную БД и последние записи без контактных данных');

Artisan::command('portal:admin {--reset : Выдать новый пароль существующему администратору}', function () {
    $role = Role::where('slug', 'administrator')->first();
    if (!$role) {
        $this->error('Сначала выполните migrate --seed.');
        return 1;
    }
    $admin = Administrator::firstOrNew(['username' => 'admin']);
    if ($admin->exists && !$this->option('reset')) {
        $this->info('Администратор уже создан. Для смены пароля выполните portal:admin --reset.');
        return 0;
    }
    $password = Str::random(18);
    DB::transaction(function () use ($admin, $role, $password) {
        if (!$admin->exists) $admin->name = 'Кирилл Калашников';
        $admin->password = Hash::make($password);
        $admin->remember_token = null;
        $admin->save();
        $admin->roles()->syncWithoutDetaching([$role->id]);
        if ($this->option('reset') && config('session.driver') === 'database') {
            DB::table(config('session.table'))->delete();
        }
    });
    $this->line('Login: admin');
    $this->line('Password: '.$password);
    $this->info('Сохраните пароль. Он показывается один раз.');
})->purpose('Создать администратора или сменить пароль и завершить все сеансы');
