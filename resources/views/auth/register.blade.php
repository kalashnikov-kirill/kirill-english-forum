@extends('layout')
@section('title','Регистрация')
@section('content')
@include('auth.form',['new'=>true])
@endsection
