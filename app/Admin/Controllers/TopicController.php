<?php

namespace App\Admin\Controllers;

use App\Models\{Topic, User};
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\{Form, Grid, Show};
use Illuminate\Support\Str;

class TopicController extends AdminController
{
    protected $title = 'Темы';

    protected function grid()
    {
        $grid = new Grid(new Topic());
        $grid->model()->with('user')->orderByDesc('id');
        $grid->column('id', '№')->sortable();
        $grid->column('title', 'Заголовок')->display(fn ($v) => e(Str::limit($v, 64)));
        $grid->column('user.name', 'Автор');
        $grid->column('category', 'Раздел')->display(fn ($v) => Topic::CATEGORIES[$v] ?? '—');
        $grid->column('visible', 'Видимость')->display(fn ($v) => $v ? 'Видна' : 'Скрыта');
        $grid->column('locked', 'Обсуждение')->display(fn ($v) => $v ? 'Закрыто' : 'Открыто');
        $grid->column('pinned', 'Закреплена')->display(fn ($v) => $v ? 'Да' : 'Нет');
        $grid->filter(function ($filter) {
            $filter->like('title', 'Заголовок');
            $filter->equal('category', 'Раздел')->select(Topic::CATEGORIES);
            $filter->equal('visible', 'Видимость')->select([1 => 'Видна', 0 => 'Скрыта']);
            $filter->equal('locked', 'Обсуждение')->select([0 => 'Открыто', 1 => 'Закрыто']);
        });
        $grid->disableExport();
        $grid->disableRowSelector();
        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(Topic::findOrFail($id));
        $show->field('id', '№');
        $show->field('title', 'Заголовок');
        $show->field('user_id', 'Автор')->as(fn ($id) => User::find($id)?->name);
        $show->field('category', 'Раздел')->as(fn ($v) => Topic::CATEGORIES[$v] ?? '—');
        $show->field('body', 'Текст темы');
        $show->field('visible', 'Видимость')->as(fn ($v) => $v ? 'Видна' : 'Скрыта');
        $show->field('locked', 'Обсуждение')->as(fn ($v) => $v ? 'Закрыто' : 'Открыто');
        $show->field('pinned', 'Закреплена')->as(fn ($v) => $v ? 'Да' : 'Нет');
        $show->field('views', 'Просмотры');
        $show->field('created_at', 'Создана');
        return $show;
    }

    protected function form()
    {
        $form = new Form(new Topic());
        if ($form->isCreating()) {
            $form->select('user_id', 'Автор')->options(User::orderBy('name')->pluck('name', 'id'))
                ->rules('required|integer|exists:users,id');
        }
        $form->select('category', 'Раздел')->options(Topic::CATEGORIES)
            ->rules('required|in:'.implode(',', array_keys(Topic::CATEGORIES)));
        $form->text('title', 'Заголовок')->rules('required|string|min:6|max:140');
        $form->textarea('body', 'Текст темы')->rows(8)->rules('required|string|min:10|max:5000');
        $form->select('visible', 'Видимость')->options([1 => 'Видна', 0 => 'Скрыта'])
            ->default(1)->rules('required|in:0,1')
            ->help('Скрытая тема и все её ответы остаются в базе данных.');
        $form->select('locked', 'Обсуждение')->options([0 => 'Открыто', 1 => 'Закрыто'])
            ->default(0)->rules('required|in:0,1')
            ->help('В закрытой теме участники не могут добавлять ответы.');
        $form->select('pinned', 'Закреплена')->options([0 => 'Нет', 1 => 'Да'])
            ->default(0)->rules('required|in:0,1');
        return $form;
    }
}
