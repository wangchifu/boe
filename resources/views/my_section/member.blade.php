@extends('layouts.app_clean')

@section('title','新增科室成員 | ')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="">
                <div class="card">
                    <div class="card-head">
                        <img class="card-img-top img-responsive" src="{{ asset('images/small/member_add.png') }}">
                    </div>
                    <div class="card-body">
                        <h5>
                            {{ $sections[auth()->user()->section_id] }}
                        </h5>
                        <p>
                            方式一：從教育處所有帳號選擇
                        {{ Form::open(['route'=>'my_section.member_update','method'=>'post']) }}
                        <div class="form-group">
                            {{ Form::select('user_id',$select_users,null,['class'=>'form-control']) }}
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('確定？')">方式一送出
                            </button>
                        </div>
                        <input type="hidden" name="section_id" value="{{ auth()->user()->section_id }}">
                        {{ Form::close() }}
                        </p>
                        <p>
                            方式二：輸入本站任一帳號(可加入帳號掛學校的調府教師，例如要加入foo@chc.edu.tw，請輸入foo)
                        @include('layouts.errors')
                        {{ Form::open(['route'=>'my_section.member_update2','method'=>'post']) }}
                        <div class="form-group">
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('確定？')">方式二送出
                            </button>
                        </div>
                        <input type="hidden" name="section_id" value="{{ auth()->user()->section_id }}">
                        {{ Form::close() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var validator = $("#this_form").validate();
    </script>
@endsection
