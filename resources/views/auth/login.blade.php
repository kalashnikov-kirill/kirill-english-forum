@extends('layout')
@section('title','Вход')
@section('content')
@include('auth.form',['new'=>false])
@endsection
