<?php

use Encore\Admin\Facades\Admin;
use Encore\Admin\Form;

Form::forget(['map', 'editor', 'file', 'image', 'multipleFile', 'multipleImage']);
Admin::style(view('admin.style')->render());
