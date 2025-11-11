<div style="position:relative; min-height:100%;">
    <ul id="sidebarnav" style="padding-bottom:80px;">
        @if(auth('admin')->check())
            <li>
                <a href="/" class="waves-effect"><i class="fa fa-clock-o m-r-10" aria-hidden="true"></i>Dashboard</a>
            </li>

            <li>
                <a href="/admin" class="waves-effect"><i class="fa fa-user m-r-10" aria-hidden="true"></i>Data Admin</a>
            </li>
            <li>
                <a href="/minuman" class="waves-effect"><i class="fa fa-user m-r-10" aria-hidden="true"></i>Data Menu Minuman</a>
            </li>
            <li>
                <a href="/penjualan" class="waves-effect"><i class="fa fa-user m-r-10" aria-hidden="true"></i>Data Penjualan</a>
            </li>
        @else
            <li>
                <a href="{{ route('admin.login') }}" class="waves-effect"><i class="fa fa-sign-in m-r-10" aria-hidden="true"></i>Admin Login</a>
            </li>
        @endif
    </ul>

    @if(auth('admin')->check())
        <div style="position:absolute; bottom:18px; left:0; right:0; padding:0 16px;">
            <button type="button" class="btn btn-block btn-outline-success" data-toggle="modal" data-target="#logoutModal">
                <i class="fa fa-sign-out m-r-10"></i>Logout
            </button>
        </div>
    @endif
</div>
