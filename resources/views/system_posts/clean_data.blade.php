@extends('layouts.app')

@section('title','系統公告 | ')

@section('content')
    <div class="container">
        <div class="py-5">
            <div class="">
                <div class="card">
                    <div class="card-header text-center">
                        <h3 class="py-2">
                            清理公告及填報
                        </h3>
                    </div>
                    <div class="card-body">
                        {{ Form::open(['route' => 'system_posts.clean_post', 'method' => 'POST']) }}                        
                        <div class="form-group">
                            <label class="text-danger"><strong>*從哪一個 ID 開始往前刪公告</strong></label>
                            <input type="number" name="post_id" value="" class="form-control" required>
                        </div>                        
                        <div class="form-group">
                            <button class="btn btn-primary btn-sm" onclick="return confirm('確定送出？無法回覆喔！')">送出</button>
                        </div>
                        {{ Form::close() }}
                        <hr>    
                        {{ Form::open(['route' => 'system_posts.clean_report', 'method' => 'POST']) }}                        
                        <div class="form-group">
                            <label class="text-danger"><strong>*從哪一個 ID 開始往前刪填報</strong></label>
                            <input type="number" name="report_id" value="" class="form-control" required>
                        </div>                        
                        <div class="form-group">
                            <button class="btn btn-primary btn-sm" onclick="return confirm('確定送出？無法回覆喔！')">送出</button>
                        </div>
                        {{ Form::close() }}    
                        @include('layouts.errors')                                                                                                              
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
