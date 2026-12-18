@extends('layouts.app')

@section('title', $page->meta_title ?: $page->heading)
@section('meta_description', $page->meta_description)

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css')}}" />
@endpush

@section('content')
  <main>
    <section class="legal-page">
      <div class="container">
        <h1>{{ $page->heading ?: $page->page_name }}</h1>

        <div class="legal-page__content">
          {!! $page->content !!}
        </div>
      </div>
    </section>
  </main>
@endsection

@push('scripts')
  <script>
    $(function () {
        var $header = $('header');

        function keepHeaderFixed() {
            if (!$header.hasClass('header-fixed')) {
            $header.addClass('header-fixed');
            }
        }

        keepHeaderFixed();
        $(window).on('load scroll resize', keepHeaderFixed);
    });
  </script>
@endpush