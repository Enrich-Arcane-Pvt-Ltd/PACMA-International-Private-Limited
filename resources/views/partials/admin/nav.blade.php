@php
$users = \Auth::user();
$profile = asset(Storage::url('uploads/avatar/'));
$currantLang = $users->currentLanguage();
$languages = Utility::languages();
@endphp
<!-- Head -->
<div class="col-12 pacma-topbar-wrap">
    <div class="cus_show br-4 p-1 text-center mb-3">
        <div class="row justify-content-between align-items-center">
            <div class="col-auto">
                <a href="#" data-toggle="sidebar" class="pacma-sidebar-toggle" title="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </a>
            </div>
    <div class="col-auto ">
        <div class="m-2 d-flex bg-main_2 br-4">
            <div class="p-1">
                <a href="#" data-toggle="dropdown" class="pacma-nav-user-btn" title="{{ $users->name }}">
                    @if (!empty($users->avatar) && $users->avatar !== 'avatar.png')
                        <img alt="image" src="{{ $profile . '/' . $users->avatar }}" class="pacma-user-img">
                    @else
                        <span class="pacma-user-fallback"><i class="fas fa-user"></i></span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-title">{{__('Welcome!')}}</div>
                    @if (\Auth::guard('customer')->check())
                    <a href="{{route('customer.profile')}}" class="dropdown-item has-icon">
                        <i class="far fa-user"></i> {{__('My profile')}}
                    </a>
                    @elseif(\Auth::guard('vender')->check())
                    <a href="{{route('vender.profile')}}" class="dropdown-item has-icon">
                        <i class="far fa-user"></i> {{__('My profile')}}
                    </a>
                    @else
                    <a href="{{route('profile')}}" class="dropdown-item has-icon">
                        <i class="far fa-user"></i> {{__('My profile')}}
                    </a>
                    @endif
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('frm-logout').submit();"
                        class="dropdown-item has-icon text-danger">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>{{__('Logout')}}</span>
                    </a>
                    @if (\Auth::guard('customer')->check())
                    <form id="frm-logout" action="{{ route('customer.logout') }}" method="POST" class="d-none">
                        {{ csrf_field() }}
                    </form>
                    @else
                    <form id="frm-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                        {{ csrf_field() }}
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
