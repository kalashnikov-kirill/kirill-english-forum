<?php
namespace App\Admin\Controllers;
use Encore\Admin\Controllers\AuthController as BaseAuthController;
use Encore\Admin\Form;
use Illuminate\Support\Facades\Hash;
class AuthController extends BaseAuthController {
    protected function settingForm() {
        $class = config('admin.database.users_model');
        $form = new Form(new $class());
        $form->display('username','Логин');
        $form->text('name','Имя')->rules('required|max:100');
        $form->password('password','Новый пароль')->rules('required|min:8|confirmed');
        $form->password('password_confirmation','Повторите пароль')->rules('required');
        $form->ignore(['password_confirmation']);
        $form->setAction(admin_url('auth/setting'));
        $form->saving(function(Form $form){$form->password=Hash::make($form->password);});
        return $form;
    }
}
