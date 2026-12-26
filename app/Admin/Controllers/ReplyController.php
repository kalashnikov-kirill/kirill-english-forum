<?php

namespace App\Admin\Controllers;

use App\Models\{Reply, Topic, User};
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\{Form, Grid, Show};
use Illuminate\Support\Str;

class ReplyController extends AdminController
{
    protected $title = 'Ответы';

    protected function grid()
    {
        $grid = new Grid(new Reply());
        $grid->model()->with(['topic', 'user'])->orderByDesc('id');
        $grid->column('id', '№')->sortable();
        $grid->column('topic.title', 'Тема')->display(fn ($v) => e(Str::limit($v, 52)));
        $grid->column('user.name', 'Автор');
        $grid->column('body', 'Текст ответа')->display(fn ($v) => e(Str::limit($v, 90)));
        $grid->column('visible', 'Видимость')->display(fn ($v) => $v ? 'Виден' : 'Скрыт');
        $grid->column('created_at', 'Создан');
        $grid->filter(function ($filter) {
            $filter->equal('topic_id', '№ темы');
            $filter->like('body', 'Текст ответа');
            $filter->equal('visible', 'Видимость')->select([1 => 'Виден', 0 => 'Скрыт']);
        });
        $grid->disableExport();
        $grid->disableRowSelector();
        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(Reply::findOrFail($id));
        $show->field('id', '№');
        $show->field('topic_id', 'Тема')->as(fn ($id) => Topic::find($id)?->title);
        $show->field('user_id', 'Автор')->as(fn ($id) => User::find($id)?->name);
        $show->field('body', 'Текст ответа');
        $show->field('visible', 'Видимость')->as(fn ($v) => $v ? 'Виден' : 'Скрыт');
        $show->field('created_at', 'Создан');
        return $show;
    }

    protected function form()
    {
        $form = new Form(new Reply());
        if ($form->isCreating()) {
            $form->select('topic_id', 'Тема')->options(Topic::orderByDesc('id')->pluck('title', 'id'))
                ->rules('required|integer|exists:topics,id');
            $form->select('user_id', 'Автор')->options(User::orderBy('name')->pluck('name', 'id'))
                ->rules('required|integer|exists:users,id');
        }
        $form->textarea('body', 'Текст ответа')->rows(8)->rules('required|string|min:2|max:3000');
        $form->select('visible', 'Видимость')->options([1 => 'Виден', 0 => 'Скрыт'])
            ->default(1)->rules('required|in:0,1')
            ->help('Скрытый ответ остаётся в базе данных. Если тема скрыта, её ответы тоже недоступны на форуме.');
        return $form;
    }
}
