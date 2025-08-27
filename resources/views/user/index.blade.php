@extends('user.layout')
@section('body')
<main id="main" role="main">
    <section class="main-slider">
        <ul class="list-unstyled social-network">
            <li class="facebook"><a href="#" class="icon-facebook"></a></li>
            <li class="instagram"><a href="#" class="icon-instagram"></a></li>
        </ul>
        <div id="main-slider">
            @if(isset($slides) && count($slides) > 0)
                @foreach($slides as $slide)
                    <div class="slide">
                        <div class="container">
                            <div class="row">
                                <div class="col-xs-12">
                                    <div class="beans-slider">
                                        <div class="border">
                                            <h1 class="slider-heading">{{ $slide['title'] }}</h1>
                                            <div class="img-holder">
                                                <img src="{{ asset('public/frontend/images/' . $slide['image']) }}" alt="{{ $slide['title'] }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p>Không có slide nào để hiển thị.</p>
            @endif
        </div>
    </section>
</main>
@endsection