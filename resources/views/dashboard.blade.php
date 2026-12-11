@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3>Xoş gəldiniz, {{ auth()->user()->name }}!</h3>
    <p class="text-muted">Rolunuz: {{ auth()->user()->role->label() }}. Dashboard Mərhələ 8-də hazırlanacaq.</p>
@endsection