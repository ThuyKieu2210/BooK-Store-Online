<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="{{ asset('public/frontend/css/bootstrap.css') }}">
    <!-- <link rel="stylesheet" href="{{ asset('public/frontend/css/fonts.css') }}"> -->
    <link rel="stylesheet" href="{{ asset('public/frontend/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/css/color.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/css/font-awesome.min.css') }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.slim.min.js"></script>

</head>

<body>
   
    <div id="wrapper">
        <!-- header of the page -->
        <header id="header" class="sticky-header">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <!-- logo of the page -->
                        <div class="logo">
                            <a href="{{ url('/') }}"><img src="{{ asset('public/frontend/images/logo.png') }}"
                                    alt="BOOK-STORE"></a>
                        </div>
                        <div class="nav-holder">
                            <a href="#" class="nav-opener"><span>menu</span></a>
                            <!-- nav of the page -->
                            <nav id="nav">
                                <ul class="list-unstyled">
                                    <li class="">
                                        <a href="{{ url('/') }}">Trang chủ</a>

                                    </li>
                                    <li class="mega-drop">
                                        <a href="{{ url('/shop') }}">Cửa hàng</a>
                                        <div class="drop-holder">
                                            <div class="coll">
                                                <strong class="title">TRANG CỬA HÀNG</strong>
                                                <ul class="list-unstyled">
                                                    <li><a href="{{ url('/shop') }}">Tất cả sản phẩm</a></li>
                                                </ul>
                                            </div>
                                            <div class="coll">
                                                <strong class="title">SẢN PHẨM</strong>
                                                <ul class="list-unstyled">
                                                    <li><a href="{{ url('/top') }}">SẢN PHẨM HÀNG ĐẦU</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </li>
                                    @if (Auth::check())
                                    <li class="">
                                        <a href="{{ url('/profile') }}">Profile</a>
                                    </li>
                                    <li class="">
                                        <a href="{{ url('/order') }}">Đặt hàng</a>
                                    </li>
                                    @endif

                                    <li class="mega-drop">
                                        <a href="{{ url('/list-cart') }}">Giỏ hàng</a>
                                    </li>

                                </ul>
                            </nav>
                            <div class="align-right">
                                <ul class="list-unstyled icon-list">

                                    <li>
                                        @if (Auth::check())
                                        <a href="{{ url('/logout') }}"><i class="fa-solid fa-right-from-bracket"></i></a>
                                        @else
                                        <a href="{{ url('/login') }}"><i class="fa-solid fa-user-plus"></i></a>
                                        @endif

                                        <a class="btn-search" href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
                                    </li>

                                    <li class="cart-box hidden-xs">
                                        <div class="change-item-cart">
                                            <a class="cart-opener opener-icons" href="javascript:">
                                                <i class="icon-cart"></i>
                                                @if (Session::get('Cart') !== null)
                                                @php
                                                $cart = Session::get('Cart');
                                                @endphp
                                                <span class="cart-num">{{ $cart->totalQuantity }}</span>
                                                @else
                                                <span class="cart-num">0</span>
                                                @endif
                                            </a>

                                            <div class="cart-drop">
                                                <div class="cart-holder">
                                                    @if (Session::get('Cart') !== null)
                                                    <strong class="main-title">You have
                                                        <i>{{ $cart->totalQuantity }} items</i> in your
                                                        card</strong>
                                                    <ul class="cart-list list-unstyled">
                                                        @foreach ($cart->products as $product)
                                                        <li>
                                                            <div class="image">
                                                                <a href="#"><img alt="Image Description"
                                                                        src="{{ asset('public/uploads/products/' . $product['productInfo']->image1) }}"></a>
                                                            </div>
                                                            <div class="description">
                                                                <span class="product-name"><a
                                                                        href="#">{{ substr($product['productInfo']->name, 0, 20) }}
                                                                        (x{{ $product['quantity'] }})</a></span>
                                                                <span class="price">{{ $product['price'] }}
                                                                    VNĐ</span>
                                                            </div>

                                                            <a class="icon-close remove-item" href="javascript:"
                                                                id="{{ $product['productInfo']->id }}"></a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                    <div class="total-price-area">
                                                        <span class="title-text">Tổng</span>
                                                        <span class="price">{{ $cart->totalPrice }} VNĐ</span>
                                                    </div>
                                                    @endif

                                                    <a href="{{ url('/list-cart') }}" class="btn"
                                                        style="margin: 2% 15%; width: 70%;">View card</a>

                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <script>
            $(document).ready(function() {
                $(".change-item-cart").on("click", ".remove-item", function() {
                    var id = $(this).attr('id');
                    $(".icon-list").addClass("cart-active");
                    var url = "{{ route('deleteitemcart') }}";
                    $.ajax({
                        type: 'get',
                        url: url,
                        data: {
                            id: id
                        },

                        success: function(response) {
                            //alert(response)
                            $('.change-item-cart').empty();
                            $('.change-item-cart').html(response);
                            alertify.error('Remove Item in Cart');

                        }
                    });
                });
            });
        </script>
        <script>


        </script>
        <!-- Search Popup of the page -->
        <div class="search-popup">
            <div class="holder">
                <div class="col">
                    <div class="block-holder">
                        <a href="#" class="close-btn"><i class="icon-close"></i></a>
                        <form action="#" class="submit-form">
                            <fieldset>
                                <label for="search" class="icon-search"></label>
                                <input type="search" id="search">
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- end header --}}
        @yield('body')

        {{-- footer --}}
        <footer id="footer" class="wow fadeInUp" data-wow-delay="0.4s">
            <span class="free-ship">FREE SHIPPING</span>
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-4 col-lg-4 txt-holder">
                        <div class="footer-logo">
                            <a href="index.html">Sách</a>
                        </div>

                    </div>
                    <div class="col-xs-12 col-sm-4 col-lg-3">
                        <h3>contact us</h3>
                        <!-- Contact of the page -->
                        <ul class="list-unstyled contact-info">
                            <li><i class="icon icon-location"></i>
                                <address>Limited. 222-UTC , EU .</address>
                            </li>
                            <li><i class="icon icon-email"></i><a class="txt" href="#">Support@emtheme.com</a></li>
                            <li><i class="icon icon-phone"></i><a class="txt" href="#">(00)-213 1234567</a></li>
                            <li><i class="icon icon-printer"></i><a class="txt" href="#">(00)-213 1879017</a></li>
                        </ul>
                    </div>
                    <div class="col-xs-12 col-sm-4 col-lg-5">
                        <h3>intagram feed</h3>
                        <!-- Instagram of the page -->
                        <ul class="list-unstyled instagram-list">
                            <li><a href="#"><img src="{{asset('public/frontend/images/s1.jpg')}}" alt="image description"></a></li>
                            <li><a href="#"><img src="{{asset('public/frontend/images/s2.jpg')}}" alt="image description"></a></li>
                            <li><a href="#"><img src="{{asset('public/frontend/images/s1.jpg')}}" alt="image description"></a></li>
                            <li><a href="#"><img src="{{asset('public/frontend/images/s2.jpg')}}" alt="image description"></a></li>
                            <li><a href="#"><img src="{{asset('public/frontend/images/s1.jpg')}}" alt="image description"></a></li>
                            <li><a href="#"><img src="{{asset('public/frontend/images/s2.jpg')}}" alt="image description"></a></li>
                            <li><a href="#"><img src="{{asset('public/frontend/images/s1.jpg')}}" alt="image description"></a></li>
                            <li><a href="#"><img src="{{asset('public/frontend/images/s2.jpg')}}" alt="image description"></a></li>

                        </ul>
                    </div>
                </div>
            </div>
            <span class="support">24H SUPPORT</span>
        </footer>

    </div>
</body>

</html>