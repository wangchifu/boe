@extends('layouts.app')

@section('title',$section_name.' | ')

@section('content')
<div class="container">
    <div class="py-5">
        <div class="">
            <h1>{{ $section_name }} 檔案上傳</h1>
            <?php
            $final = end($folder_path);
            $final_key = key($folder_path);
            $p="";
            $f="app/public/open_files";
            $last_folder = "";
            ?>
            路徑：
            @foreach($folder_path as $k=>$v)
                <?php
                if($k=="0"){
                    $k = null;

                }else{
                    $p .= '&'.$k;
                    $f .=  '/'.$v;
                }
                if($k != $final_key and !empty($k)){
                    $last_folder .= '&'.$k;
                }

                ?>
                @if($v == $final)
                    <i class="fa fa-folder-open text-warning"></i> <a href="{{ route('introductions.upload',$p) }}">{{$v}}</a>/
                @else
                    <i class="fa fa-folder text-warning"></i> <a href="{{ route('introductions.upload',$p) }}">{{$v}}</a>/
                @endif
            @endforeach
            <table class="table table-striped">
                <thead class="thead-light">
                <tr>
                    <th>目錄 / 檔案名稱</th>
                    <th>類型</th>
                    <th>數量</th>
                    <th>建立者</th>
                    <th>建立時間</th>
                </tr>
                </thead>
                <tbody>
                @if($path!=null)
                    <tr>
                        <td><i class="fas fa-arrow-circle-left"></i> <a href="{{ route('introductions.upload',$last_folder) }}">上一層</a></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endif
                @foreach($folders as $folder)
                    <?php
                    $folder_p = $path.'&'.$folder->id;
                    ?>
                    <tr>
                        <td>
                            <i class="fas fa-folder text-warning"></i> <a href="{{ route('introductions.upload',$folder_p) }}">{{ $folder->name }}</a></td>
                        </td>
                        <td>
                            <?php $n = \App\Upload::where('folder_id',$folder->id)->count();?>
                            <strong>目錄</strong>
                                <a href="javascript:open_edit('{{ route('introductions.upload_edit',['upload'=>$folder->id,'path'=>$folder_p]) }}','新視窗')">
                                    <i class="fas fa-edit text-primary"></i>
                                </a>
                            @if($n == 0)
                                <a href="{{ route('open_files.delete',$folder_p) }}" id="delete_folder{{ $folder->id }}" onclick="return confirm('確定刪除目錄嗎？')"><i class="fas fa-minus-square text-danger"></i></a>
                            @endif
                        </td>
                        <td>
                            {{ $n }} 個項目
                        </td>
                        <td>
                            @if(!empty($folder->user))
                                {{ $folder->user->name }}
                            @else
                                使用者已刪除
                            @endif                            
                        </td>
                        <td>
                            @if(file_exists(storage_path($f.'/'.$folder->name)))
                                {{ date ("Y-m-d H:i:s",filemtime(storage_path($f.'/'.$folder->name))) }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                @foreach($files as $file)
                    <?php
                    $file_p = $path.'&'.$file->id;
                    ?>
                    <tr>
                        <td>
                            <i class="fas fa-file text-info"></i> <a href="{{ route('open_files.download',$file_p) }}">{{ $file->name }}</a></td>
                        </td>
                        <td>
                            檔案
                            <a href="javascript:open_edit('{{ route('introductions.upload_edit',['upload'=>$file->id,'path'=>$file_p]) }}','新視窗')">
                                <i class="fas fa-edit text-primary"></i>
                            </a>
                            <a href="{{ route('open_files.delete',$file_p) }}" id="delete_file{{ $file->id }}" onclick="return confirm('確定刪除？')"><i class="fas fa-minus-square text-danger"></i></a>
                        </td>
                        <td>
                            @if(file_exists(storage_path($f.'/'.$file->name)))
                                {{ filesizekb(storage_path($f.'/'.$file->name)) }} kB
                            @else
                                <span class="badge badge-danger">遺失請刪除</span>
                            @endif

                        </td>
                        <td>
                            @if(!empty($file->user))
                                {{ $file->user->name }}
                            @else
                                使用者已刪除
                            @endif                            
                        </td>
                        <td>
                            @if(file_exists(storage_path($f.'/'.$file->name)))
                                {{ date ("Y-m-d H:i:s",filemtime(storage_path($f.'/'.$file->name))) }}
                            @endif
                        </td>
                    </tr>
                @endforeach
                @foreach($urls as $url)
                    <?php
                    $url_p = $path.'&'.$url->id;
                    ?>
                    <tr>
                        <td>
                            <i class="fas fa-external-link-square-alt text-primary"></i> <a href="{{ $url->url }}" target="_blank">{{ $url->name }}</a></td>
                        </td>
                        <td>
                            連結
                            <a href="javascript:open_edit('{{ route('introductions.upload_edit',['upload'=>$url->id,'path'=>$url_p]) }}','新視窗')">
                                <i class="fas fa-edit text-primary"></i>
                            </a>
                            <a href="{{ route('open_files.delete',$url_p) }}" id="delete_url{{ $url->id }}" onclick="return confirm('確定刪除？')"><i class="fas fa-minus-square text-danger"></i></a>
                        </td>
                        <td>
                            -
                        </td>
                        <td>
                            {{ $url->user->name }}
                        </td>
                        <td>
                            {{ $url->created_at }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <hr>
            <div class="card my-4">
                <h3 class="card-header">新增</h3>
                <div class="card-body">
                    {{ Form::open(['route' => 'open_files.create_folder', 'method' => 'POST','id'=>'create_folder']) }}
                    <div class="form-group">
                        <label for="name"><strong>1.子目錄</strong></label>
                        {{ Form::text('name',null,['id'=>'name','class' => 'form-control','placeholder'=>'名稱','required'=>'required']) }}
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="folder_id" value="{{ $folder_id }}">
                        <input type="hidden" name="path" value="{{ $path }}">
                        <button class="btn btn-success btn-sm" onclick="return confirm('確定新增子目錄')"><i class="fas fa-plus"></i> 新增子目錄</button>
                    </div>
                    {{ Form::close() }}
                    <hr>
                    @include('layouts.errors')
                    {{ Form::open(['route' => 'open_files.upload_file', 'method' => 'POST','id'=>'upload_file','files' => true]) }}
                    <div class="form-group">
                        <label for="file"><strong>2.檔案( 不大於10MB，若為文字檔，請改為[ <a href="https://www.ndc.gov.tw/cp.aspx?n=d6d0a9e658098ca2" target="_blank">ODF格式</a> ] )</strong><small class="text-secondary">txt, zip, jpg, png, gif, pdf, odt, ods, mp3, mp4 檔</small></label>
                        {{ Form::file('files[]', ['class' => 'form-control','multiple'=>'multiple','required'=>'required']) }}
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="folder_id" value="{{ $folder_id }}">
                        <input type="hidden" name="path" value="{{ $path }}">
                        <button class="btn btn-success btn-sm" onclick="return confirm('確定新增檔案')"><i class="fas fa-plus"></i> 新增檔案</button>
                    </div>
                    {{ Form::close() }}
                    <hr>
                    {{ Form::open(['route' => 'open_files.create_url', 'method' => 'POST','id'=>'create_url']) }}
                    <div class="form-group">
                        <label for="file"><strong>3.連結</strong><small class="text-secondary">方便連至雲端硬碟</small></label>
                        {{ Form::text('name',null,['id'=>'name','class' => 'form-control','placeholder'=>'名稱','required'=>'required']) }}
                        {{ Form::text('url',null,['id'=>'url','class' => 'form-control','placeholder'=>'網址','required'=>'required']) }}
                        <input type="radio" value="31" name="type" id="type31" checked> <label for="type31">雲端目錄</label> <input type="radio" value="32" name="type" id="type32"> <label for="type32">雲端檔案</label>
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="folder_id" value="{{ $folder_id }}">
                        <input type="hidden" name="path" value="{{ $path }}">
                        <button class="btn btn-success btn-sm" onclick="return confirm('確定新增連結')"><i class="fas fa-plus"></i> 新增連結</button>
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function open_edit(url,name)
    {
        window.open(url,name,'statusbar=no,scrollbars=yes,status=yes,resizable=yes,width=850,height=400');
    }
</script>
@endsection
