@extends('layouts.app')

@section('title','修改宣導網站 | ')

@section('content')
<div class="container">
    <div class="py-5">
        <div class="">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('links.index') }}">宣導網站列表</a></li>
                    <li class="breadcrumb-item active" aria-current="page">修改宣導網站</li>
                </ol>
            </nav>
            <div class="card">
                <div class="card-header text-center">
                    <h3 class="py-2">
                        修改宣導網站
                    </h3>
                </div>
                <div class="card-body">
                    @include('layouts.errors')
                    {{ Form::model($link,['route' => ['links.update',$link->id], 'method' => 'PATCH','files'=>true,'id'=>'this_form']) }}
                    <div class="form-group">
                        <label for="name">名稱*</label>
                        {{ Form::text('name',null,['id'=>'name','class' => 'form-control','required'=>'required', 'placeholder' => '名稱']) }}
                    </div>
                    <div class="form-group">
                        <label for="type">類別</label>
                        {{ Form::select('type',$types,null,['id'=>'type','class' => 'form-control', 'placeholder' => '不分']) }}
                    </div>
                    <div clas="form-group">
                        <?php
                        $image = asset('storage/links/'.$link->image);
                        ?>
                        <img src="{{ $image }}" class="image" height="50">
                    </div>
                    <div class="form-group">
                        <label for="image">再傳圖片(600x200)<small class="text-secondary">(取代上方圖片)</small></label><br>
                        <input type="file" name="image" id="image">
                    </div>
                    <div class="form-group">
                        <label for="url">網址*</label>
                        {{ Form::text('url',null,['id'=>'url','class' => 'form-control','required'=>'required', 'placeholder' => 'https://']) }}
                    </div>
                    <div class="form-group">
                        <label for="order_by">排序</label>
                        {{ Form::text('order_by',null,['id'=>'order_by','class' => 'form-control', 'placeholder' => '數字']) }}
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('確定儲存嗎？')">
                            <i class="fas fa-save"></i> 儲存設定
                        </button>
                    </div>
                    <script>
                        var validator = $("#this_form").validate();
                    </script>

                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
