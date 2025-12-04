@extends('layouts.app_clean')

@section('title','學校帳號管理 | ')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="">
            <div class="card">
                <div class="card-head">
                    <img class="card-img-top img-responsive" src="{{ asset('images/small/school_power.png') }}">
                </div>
                <div class="card-body">
                    {{ Form::model($user,['route'=>['school_acc.update',$user->id],'method'=>'post']) }}
                    <table class="table table-hover">
                        <tr>
                            <td> 
                                {{ $user->name }}({{ $user->username }})
                            </td>
                            <?php
                                $title_array = explode(',',$user->kind);
                            ?>
                            <td>目前職稱為：{{ $user->title }}<br>改為：                            
                                <select class="form-control" id="title" name="title" tabindex="1" required>
                                    @foreach($title_array as $k => $v)
                                        <option value="{{ $v }}" {{ ($user->title == $v) ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach                            
                                </select> 
                            </td>
                            <td>
                                <?php
                                $user_power = check_a_user($user->code,$user->id);

                                $a_checked = ($user_power)?"checked":null;
                                ?>
                                <input type="checkbox" name="a_user" id="a_user" {{ $a_checked }} onclick="check_another()"> <label for="a_user">管理+審核權</label>
                            </td>
                            <td>
                                <?php
                                $user_power = check_b_user($user->code,$user->id);

                                $b_checked = ($user_power)?"checked":null;
                                ?>
                                <input type="checkbox" name="b_user" id="b_user" {{ $b_checked }}> <label for="b_user">簽收+填報權</label>
                            </td>
                            <td>
                                <button class="btn btn-success btn-sm" onclick="return confirm('確定？')">儲存</button>
                            </td>
                        </tr>
                    </table>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function check_another(){
        if($('#a_user').prop('checked')){
            $('#b_user').prop("checked", true);
        }
    }
</script>
@endsection
