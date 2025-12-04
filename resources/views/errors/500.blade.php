@extends('layouts.app')

@section('title', '404錯誤')

@section('content')
<div class="container">
    <div class="py-5">
        <div class="col-12">
            <h1 class="display-4 text-dark">Hello, 你弄錯了!</h1>
            <p class="lead">這是伺服器錯誤頁面，先返回首頁吧！</p>
            <h2 class="text-danger">錯誤說明：<strong>伺服器錯誤</strong></h2>
            <p class="lead">
                <a class="btn btn-secondary btn-lg" href="{{ route('index') }}" role="button"><i class="fas fa-backward"></i> 返回上一頁</a>
            </p>
        </div>
    </div>
    </div>
@endsection
