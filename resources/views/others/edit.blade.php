@extends('layouts.app')

@section('title','修改其他連結 | ')

@section('content')
<div class="container">
    <div class="py-5">
        <div class="">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('others.index') }}">其他連結列表</a></li>
                    <li class="breadcrumb-item active" aria-current="page">修改連結</li>
                </ol>
            </nav>
            <div class="card">
                <div class="card-header text-center">
                    <h3 class="py-2">
                        修改其他連結
                    </h3>
                </div>
                <div class="card-body">
                    @include('layouts.errors')
                    {{ Form::model($other,['route' => ['others.update',$other->id], 'method' => 'PATCH','id'=>'this_form']) }}
                    @include('others.form')
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
