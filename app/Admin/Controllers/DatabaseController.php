<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Support\PortalDatabase;
use Encore\Admin\Layout\Content;

class DatabaseController extends Controller
{
    public function index(Content $content, PortalDatabase $database)
    {
        return $content->title('База данных')
            ->description('Только просмотр')
            ->body(view('admin.database', $database->snapshot()));
    }
}
