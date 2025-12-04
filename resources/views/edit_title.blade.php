@extends('layouts.app')

@section('title','變更職稱 | ')

@section('content')
<div class="container">
    <div class="row justify-content-center pt-5">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h3 class="py-2">
                        變更職稱
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('update_title') }}" method="post">
                        @csrf
                        @method('patch')
                        <div class="form-group">
                            <label for="title">請選擇正確的職稱</label>
                            <select class="form-control" id="title" name="title" tabindex="1" required>
                            @foreach($title_array as $k => $v)
                                <option value="{{ $v }}" {{ (auth()->user()->title == $v) ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach                            
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mt-3" onclick="return confirm('確定？')"><i class="fas fa-save"></i> 送出</button>
                    </form>
                    @include('layouts.errors')
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<br>
<br>
<br>
<br>
@endsection
