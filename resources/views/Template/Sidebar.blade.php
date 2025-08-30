<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="{{ route('dashboard')}}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('public/assets/images/logo.png') }}" alt="" height="44">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('public/assets/images/logo.png') }}" alt="" height="30">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="{{ route('dashboard')}}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('public/assets/images/logo.png') }}" alt="" height="44">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('public/assets/images/logo.png') }}" alt="" height="30">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('dashboard') }}" role="button">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                    </a>
                    
                </li> <!-- end Dashboard Menu -->
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarApps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarApps">
                        <i class="ri-apps-2-line"></i> <span data-key="t-apps">Dockets</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarApps">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('docket/create') }}" class="nav-link" data-key="t-chat"> Create Docket </a>
                            </li>
                            
                            <li class="nav-item">
                                <a href="{{ route('docket/recent-docket') }}" class="nav-link"> <span data-key="t-file-manager">Update Docket</span></a>
                            </li>
                            @if(Auth::user()->role == "Admin")
                            <li class="nav-item">
                                <a href="{{ route('docket/modify-docket') }}" class="nav-link"> <span data-key="t-to-do">Modify Docket</span></a>
                            </li>
                           @endif
                            <li class="nav-item">
                                <a href="{{  route('docket/search') }}" class="nav-link" data-key="t-api-key">Search Docket</a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                
                @if(Auth::user()->role == "Admin")
                <!-------------- Invoice -------------->
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarPages" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarPages">
                        <i class="ri-pages-line"></i> <span data-key="t-pages">Invoice</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarPages">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('invoice/create') }}" class="nav-link" class="nav-link"> Create Invoice </a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" class="nav-link"> Update Invoice </a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" class="nav-link"> Invoice Management </a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" class="nav-link"> Payment Tracking </a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" class="nav-link"> Tax Calculation and Report </a>
                            </li>
                        </ul>
                    </div>
                </li>
				@endif
                
                <!-------------- Profile -------------->
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarAuth" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAuth">
                        <i class="ri-account-circle-line"></i> <span data-key="t-authentication">Profile</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarAuth">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('profile') }}" class="nav-link" data-key="t-api-key">Personal Details</a>
                            </li>
                            
                            <li class="nav-item">
                                <a href="{{ route('change-password') }}" class="nav-link" data-key="t-api-key">Change Password</a>
                            </li>
                            @if(Auth::user()->role == "Admin")
                            <li class="nav-item">
                                <a href="" class="nav-link" data-key="t-api-key">Transaction Password</a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" data-key="t-api-key">Business Details</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>

                
                
                
				@if(Auth::user()->role == "Admin")
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarForms" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarForms">
                        <i class="ri-file-list-3-line"></i> <span data-key="t-forms">Payments</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarForms">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="" class="nav-link" data-key="t-basic-elements">Recived Payment</a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" data-key="t-form-select">Payment </a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" data-key="t-checkboxs-radios">Expenditure</a>
                            </li>
                            <li class="nav-item">
                                <a href="" class="nav-link" data-key="t-pickers"> Payment Report </a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-masks.html" class="nav-link" data-key="t-input-masks">Input Masks</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarTables" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarTables">
                        <i class="ri-layout-grid-line"></i> <span data-key="t-tables">MIS</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarTables">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('mis/banklist') }}" class="nav-link" data-key="t-basic-tables">Banks</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mis/bank-brnch-list') }}" class="nav-link" data-key="t-grid-js">Volsol Branch</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mis/vender-list') }}" class="nav-link" data-key="t-list-js">Venders</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mis/clients-list') }}" class="nav-link" data-key="t-datatables">Clients</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mis/warehouse-list') }}" class="nav-link" data-key="t-datatables">Warehouse</a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                @endif
                
                

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('logout') }}">
                        <i class="ri-honour-line"></i> <span data-key="t-widgets">Logout</span>
                    </a>
                </li> 

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>