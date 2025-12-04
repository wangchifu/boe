@extends('layouts.app')

@section('title','選填科室 | ')

@section('content')
    <div class="container">
        <div class="py-5">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('posts.reviewing') }}">公告系統</a></li>
                        <li class="breadcrumb-item active" aria-current="page">選填科室</li>
                    </ol>
                </nav>
                <div class="card">
                    <div class="card-header text-center">
                        <h3 class="py-2">
                            選填科室
                            @if($user->my_section_id)
                                --{{ $sections[$user->my_section_id] }}
                            @endif
                        </h3>
                    </div>
                    <div class="card-body">
                        {{ Form::model($user,['route'=>['my_section.update',$user->id],'method'=>'patch']) }}
                        <div class="form-group">
                            {{ Form::select('my_section_id',$sections,null,['class'=>'form-control','placeholder'=>'','required'=>'required']) }}
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('確定嗎？')">送出</button>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
