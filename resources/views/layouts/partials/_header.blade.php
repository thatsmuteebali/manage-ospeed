<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
    @php($restaurant_logo=\App\Models\BusinessSetting::where(['key'=>'logo'])->first()->value)
      <a class="navbar-brand" href="#">
        <img class="navbar-brand-logo brand--logo-design-2" onerror="this.src='{{asset('assets/admin/img/160x160/img1.jpg')}}'"
                         src="{{asset('storage/business/'.$restaurant_logo)}}" alt="Logo">
      </a>
      <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
      </ul>
      <ul class="navbar-nav my-2 my-lg-0">
        <li class="nav-item dropdown">
            @php( $local = session()->has('local')?session('local'):'en')
                                @php($lang = \App\Models\BusinessSetting::where('key', 'system_language')->first())
                                @if ($lang)
                                <div
                                    class="topbar-text dropdown disable-autohide text-capitalize d-flex">
                                    <a class=" text-dark dropdown-toggle d-flex align-items-center nav-link "
                                    href="#" data-toggle="dropdown">
                                    @foreach(json_decode($lang['value'],true) as $data)
                                    @if($data['code']==$local)
                                    <i class="tio-globe"></i>
                                                {{$data['code']}}
                                    @endif
                                        @endforeach
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach(json_decode($lang['value'],true) as $key =>$data)
                                            @if($data['status']==1)
                                                <li>
                                                    <a class="dropdown-item py-1"
                                                        href="{{route('lang',[$data['code']])}}">
                                                        <img

                                                            width="18"
                                                            src="{{asset('assets/admin')}}/img/flags/{{$data['code']}}.png"
                                                            alt="{{$data['code']}}"/>
                                                        <span class="text-capitalize">{{$data['code']}}</span>
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
          </li>
      </ul>
    </div>
</div>
</nav>
