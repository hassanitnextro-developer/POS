<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="POS - Bootstrap Admin Template">
	<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
	<meta name="author" content="Dreamguys - Bootstrap Admin Template">
	<meta name="robots" content="noindex, nofollow">
	<title>Dashboard</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{asset('assets/img/favicon.png')}}">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">

	<!-- Datetimepicker CSS -->
	<link rel="stylesheet" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/dataTables.bootstrap5.min.css')}}">

    <!-- animation CSS -->
	<link rel="stylesheet" href="{{asset('assets/css/animate.css')}}">

	<!-- Select2 CSS -->
	<link rel="stylesheet" href="{{asset('assets/plugins/select2/css/select2.min.css')}}">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}">
	<link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/all.min.css')}}">

	<!-- Main CSS -->
	<link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <style>.toast-message {
        color: black !important;   /* text visible hoga */
        font-size: 16px;
    }
    .toast-success {
    background-color: #12c412 !important; /* green */
    color: #fff !important;
    font-weight: bold;
}

.toast-error {
    background-color: #dc3545 !important; /* red */
    color: #fff !important;
    font-weight: bold;
}

.toast-info {
    background-color: #17a2b8 !important; /* blue */
    color: #fff !important;
}

.toast-warning {
    background-color: black !important; /* yellow */
    color: #212529 !important;
}

.toast-message {
    font-size: 16px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.action-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 6px;
    transition: all 0.2s ease-in-out;
    background-color: #f8f9fa;
    cursor: pointer;
}

.action-icon:hover {
    background-color: #e9ecef;
    transform: scale(1.05);
}

.action-icon i {
    width: 18px;
    height: 18px;
}

.edit-delete-action {
    gap: 8px;
}


    </style>

</head>

<body>
	<div id="global-loader">
		<div class="whirly-loader"> </div>
	</div>
	<!-- Main Wrapper -->
	<div class="main-wrapper">
        @include('layouts.header')
        @include('layouts.sideNav')
        @yield('content')
        <div class="customizer-links" id="setdata">
			<ul class="sticky-sidebar">
				<li class="sidebar-icons">
					<a href="#" class="navigation-add" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-original-title="Theme">
						<i data-feather="settings" class="feather-five"></i>
					</a>
				</li>
			</ul>
		</div>

	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
	<script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>

	<!-- Feather Icon JS -->
	<script src="{{asset('assets/js/feather.min.js')}}"></script>
    <!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.carousel.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.theme.default.min.css') }}">

	<!-- Slimscroll JS -->
	<script src="{{asset('assets/js/jquery.slimscroll.min.js')}}"></script>
     <!-- Datatable JS -->
     <script src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
     <script src="{{asset('assets/js/dataTables.bootstrap5.min.js')}}"></script>

	<!-- Bootstrap Core JS -->
	<script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>

	<!-- Chart JS -->
	<script src="{{asset('assets/plugins/apexchart/apexcharts.min.js')}}"></script>
	<script src="{{asset('assets/plugins/apexchart/chart-data.js')}}"></script>

	<!-- Sweetalert 2 -->
	<script src="{{asset('assets/plugins/sweetalert/sweetalert2.all.min.js')}}"></script>
	<script src="{{asset('assets/plugins/sweetalert/sweetalerts.min.js')}}"></script>
    <!-- Moment JS (required by datetimepicker) -->
<script src="{{asset('assets/plugins/moment/moment.min.js')}}"></script>

<!-- Datetimepicker JS -->
{{-- <script src="{{asset('assets/plugins/datetimepicker/jquery.datetimepicker.full.min.js')}}"></script> --}}


	<!-- Custom JS -->
	<script src="{{asset('assets/js/theme-script.js')}}"></script>
		<script src="{{asset('assets/js/script.js')}}"></script>
<script>
        // Toastr options
        toastr.options = {
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "60",
        };

        @if(session('success'))
            toastr.success("{{ session('success') }}");
        @endif
        @if(session('fail'))
            toastr.error("{{ session('fail') }}");
        @endif
    </script>
<script>
      document.addEventListener('click', function(e) {
    if (e.target.closest('.delete-btn')) {
        e.preventDefault();
        const button = e.target.closest('.delete-btn');
        const form = button.closest('form');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit(); // ✅ Now it will only delete after confirmation
            }
        });
    }
});

</script>
  <script>
   $(document).ready(function() {
    if (typeof feather !== 'undefined') feather.replace();

    function toggleSubmenu(element) {
        const parent = element.closest('li.submenu');
        const submenu = parent.children('ul').first();

        if (parent.hasClass('submenu-open')) {
            parent.removeClass('submenu-open');
            submenu.css('max-height', '');
            parent.find('li.submenu').removeClass('submenu-open').children('ul').css('max-height', '');
        } else {
            // Close siblings
            parent.siblings('li.submenu').removeClass('submenu-open').children('ul').css('max-height', '');
            parent.addClass('submenu-open');
            submenu.css('max-height', submenu.prop('scrollHeight') + 'px');
        }
    }

    // Click handler for all submenu toggles
    $(document).on('click', '.submenu > a.submenu-toggle', function(e) {
        e.preventDefault();
        toggleSubmenu($(this));
    });

    // Auto open active menu on page load (nested-friendly)
    $('.submenu ul li a.active').each(function() {
        $(this).parents('li.submenu').each(function() {
            $(this).addClass('submenu-open');
            $(this).children('ul').css('max-height', $(this).children('ul').prop('scrollHeight') + 'px');
        });
    });
});
    </script>
	<div class="sidebar-settings nav-toggle all" id="myDiv"  onclick="toggleClass()">
        <div class="sidebar-content sticky-sidebar-one" id="sect">


            <div class="sidebar-header">
                <div class="sidebar-theme-title">


                    <h5>Theme Customizer</h5>
                    <p>Customize & Preview in Real Time</p>
                </div>
                <div class="close-sidebar-icon d-flex">
                    <a class="sidebar-refresh me-2" href="#"><i data-feather="refresh-ccw"></i></a>
                    <a class="sidebar-close" href="#"><i data-feather="x"></i></a>
                </div>
            </div>
            <form action="#" method="post">
                <div class="sidebar-body">
                    <div class="theme-mode">
                        <div class="theme-head">
                            <h6>Theme Mode</h6>
                            <p>Enjoy Dark & Light modes.</p>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="theme-mode" id="light_mode"
                                                class="check color-check stylemode alldata" value="light_mode">
                                            <label for="light_mode" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-01.jpg" alt="">
                                                <span class="theme-name">Light Mode</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="theme-mode" id="dark_mode"
                                                class="check color-check stylemode alldata" value="dark_mode"
                                                onclick="addClass()">
                                            <label for="dark_mode" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-02.jpg" alt="">
                                                <span class="theme-name">Dark Mode</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="theme-mode">
                        <div class="theme-head">
                            <h6>Direction</h6>
                            <p>Select the direction for your app.</p>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="direction" id="ltr" class="check direction"
                                                value="ltr">
                                            <label for="ltr" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-01.jpg" alt="">
                                                <span class="theme-name">LTR</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="direction" id="rtl" class="check direction"
                                                value="rtl">
                                            <label for="rtl" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-03.jpg" alt="">
                                                <span class="theme-name">RTL</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="theme-mode border-0 mb-0">
                        <div class="theme-head">
                            <h6>Layout Mode</h6>
                            <p>Select the primary layout style for your app.</p>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="layout" id="default_layout"
                                                class="check layout-mode alldata" value="default">
                                            <label for="default_layout" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-01.jpg" alt="">
                                                <span class="theme-name">Default</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="layout" id="box_layout"
                                                class="check layout-mode alldata" value="box">
                                            <label for="box_layout" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-07.jpg" alt="">
                                                <span class="theme-name">Box</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="layout" id="collapse_layout"
                                                class="check layout-mode alldata" value="collapsed">
                                            <label for="collapse_layout" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-05.jpg" alt="">
                                                <span class="theme-name">Collapsed</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="layout" id="horizontal_layout"
                                                class="check layout-mode alldata" value="horizontal">
                                            <label for="horizontal_layout" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-06.jpg" alt="">
                                                <span class="theme-name">Horizontal</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="layout" id="modern_layout"
                                                class="check layout-mode alldata" value="modern">
                                            <label for="modern_layout" class="checktoggles">
                                                <img src="assets/img/theme/theme-img-04.jpg" alt="">
                                                <span class="theme-name">Modern</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="theme-mode">
                        <div class="theme-head">
                            <h6>Navigation Colors</h6>
                            <p>Setup the color for the Navigation</p>
                        </div>
                        <div class="row">
                            <div class="col-xl-4 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="nav_color" id="light_color"
                                                class="check nav-color alldata" value="light">
                                            <label for="light_color" class="checktoggles">
                                                <span class="theme-name">Light</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="nav_color" id="grey_color"
                                                class="check nav-color alldata" value="grey">
                                            <label for="grey_color" class="checktoggles">
                                                <span class="theme-name">Grey</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 ere">
                                <div class="layout-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="status-toggle d-flex align-items-center me-2">
                                            <input type="radio" name="nav_color" id="dark_color"
                                                class="check nav-color alldata" value="dark">
                                            <label for="dark_color" class="checktoggles">
                                                <span class="theme-name">Dark</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sidebar-footer">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="footer-preview-btn">
                                <a href="#" class="btn btn-primary w-100">Preview</a>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="footer-reset-btn">
                                <button  class="btn btn-secondary w-100"
                                id="resetBtn">Reset</button>

                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <script src="{{ asset('assets/plugins/owlcarousel/owl.carousel.min.js') }}"></script>

    <script>
    $(document).ready(function(){
        $('.product-slide').owlCarousel({
            loop:true,
            margin:10,
            nav:true,
            dots:true,
            items:1,
            autoplay:true,
            autoplayTimeout:3000,
            autoplayHoverPause:true
        });
    });
    </script>


</body>

</html>

