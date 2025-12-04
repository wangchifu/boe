<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="script-src * 'unsafe-inline' 'unsafe-eval';">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title'){{ env('APP_NAME') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>
    <script src="{{ asset('js/additional-methods.min.js') }}"></script>
    <script src="{{ asset('js/messages_zh_TW.min.js') }}"></script>


    <link rel="stylesheet" href="{{ asset('bootstrap-4.1.3/css/bootstrap.min.css') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ asset('fontawesome-5.1.0/css/all.css')}}">
</head>
<body onload="window.print();">
@yield('content')
@auth
  <script>
    // Laravel session.lifetime 單位是分鐘
      let sessionLifetime = {{ config('session.lifetime') }};
      let remainingSeconds = sessionLifetime * 60;

      const timerEl = document.getElementById('session-timer');

      function formatTime(sec) {
          let m = Math.floor(sec / 60);
          let s = sec % 60;
          return `${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
      }

      function updateTimer() {
        if (remainingSeconds <= 0) {
            window.location.href = '/get_logout';
            clearInterval(timerInterval);
        } else {
            if (timerEl) {
                timerEl.textContent = `剩餘時間: ${formatTime(remainingSeconds)} 後登出，請善用暫存`;
            }
            remainingSeconds--;
        }
      }

      // 每秒更新
      updateTimer();
      let timerInterval = setInterval(updateTimer, 1000); 
  </script>
@endauth
</body>
</html>
