@extends('layouts.app')

@section('title','登入 | ')

@section('content')
<section id="contact" class="contact mb-5">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-sm-12 text-center">
              <h1 class="page-title">登入</h1>
            </div>          
            <div class="col-md-4">
                <div class="card">            
                    <div class="card-header d-flex align-items-center">
                        <a href="https://eip.chc.edu.tw" target="_blank"><img src="{{ asset('images/chc2.png') }}" alt="CHC Logo" width="50" class="me-2" style="margin-right:10px; border:1px solid #000000;"></a>
                        彰化縣教育雲端帳號登入
                    </div>
                    <div class="card-body">                
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">                        
                                <div class="text-center">
                                    <a href="{{ route('sso') }}" class="image-button">
                                        <img src="{{ asset('images/chc.jpg') }}" alt="彰化chc的logo" width="120">
                                    </a>
                                    <br>OpenID登入
                                </div>
                                @include('layouts.errors')
                                <div class="text-center mt-3">
                                    <a href="https://eip.chc.edu.tw/recovery-password" target="_blank" class="btn btn-warning">
                                        忘記密碼？
                                    </a>              
                                </div>
                                <div class="text-end">
                                    <a href="{{ route('login') }}"><i class="fas fa-cog"></i> 使用本機帳號</a>
                                </div>                                                                      
                            </div>                               
                        </div>                                  
                    </div>
                </div>  
            </div>                            
        </div>        
    </div>
</section>
@endsection
