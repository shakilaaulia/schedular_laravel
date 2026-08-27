
<!--Main layout-->
<main style="margin-top: 58px">
  <div class="container px-3 pt-4">

    <div class="card shadow-sm">
    <div class="card-body" style="padding: 0">
        <div class="row  fs-5 fw-bold text-decoration-none p-2 mx-1" style="color: #434343">
            <div class="col-sm">
            @if(auth()->check())
            @if(auth()->user()->role == 'admin')
                Admin / @yield('halaman')
            @elseif(auth()->user()->role == 'user')
                User / @yield('halaman')
            @endif
            @else
            @endif
            </div>
            <div class="col-sm text-end">
                {{ date('d M Y') }}
            </div>
        </div>
    </div>
    </div>

    <div class="pt-2">
        @yield('isihalaman')
    </div>

  </div>
</main>
<!--Main layout-->
