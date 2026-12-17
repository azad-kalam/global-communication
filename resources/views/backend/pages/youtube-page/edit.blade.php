@extends('backend.admin-master')
@section('style')
    <x-media.css />
    <link rel="stylesheet" href="{{ asset('assets/backend/css/summernote-bs4.css') }}">
@endsection
@section('site-title')
    {{ __('Participate Section') }}
@endsection
@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-lg-12">
                <div class="margin-top-40"></div>
                @include('backend/partials/toastr_message')
                @include('backend/partials/message')
                @include('backend/partials/error')
            </div>

            <div class="col-lg-12 mt-t">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title text-center">Youtube Section Settings</h4>
                        <form action="{{ route('backend.pages.youtube-page.update', $youtube->id) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT') {{-- Required for update --}}

                            <div class="row">
                                <div class="col-md-12">
                                    {{-- Youtube Heading --}}
                                    <div class="mb-3">
                                        <label for="youtube_heading" class="form-label">Youtube Heading</label>
                                        <input type="text" id="youtube_heading" name="youtube_heading"
                                            class="form-control"
                                            value="{{ old('youtube_heading', $youtube->youtube_heading) }}">
                                    </div>

                                    {{-- Youtube Link --}}
                                    <div class="mb-3">
                                        <label for="youtube_link" class="form-label">Youtube Link</label>
                                        <input type="text" id="youtube_link" name="youtube_link" class="form-control"
                                            value="{{ old('youtube_link', $youtube->youtube_link) }}">
                                    </div>

                                    {{-- Youtube Title --}}
                                    <div class="mb-3">
                                        <label for="youtube_title" class="form-label">Youtube Title</label>
                                        <input type="text" id="youtube_title" name="youtube_title" class="form-control"
                                            value="{{ old('youtube_title', $youtube->youtube_title) }}">
                                    </div>

                                    {{-- Youtube Description --}}
                                    <div class="mb-3">
                                        <label for="youtube_description" class="form-label">Youtube Description</label>
                                        <textarea id="youtube_description" name="youtube_description" class="form-control summernote" rows="5">{{ old('youtube_description', $youtube->youtube_description) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Button -->
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary mt-3 px-4">
                                    Update
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('backend.partials.media-upload.media-upload-markup')
@endsection

@section('script')
    <script src="{{ asset('assets/backend/js/dropzone.js') }}"></script>
    <script src="{{ asset('assets/backend/js/summernote-bs4.js') }}"></script>
    @include('backend.partials.media-upload.media-js')


    <script>
        (function($) {
            "use strict"
            $(document).ready(function() {
                <
                x - btn.update / >
                    $('.summernote').summernote({
                        height: 400, //set editable area's height
                        codemirror: { // codemirror options
                            theme: 'monokai'
                        },
                        callbacks: {
                            onChange: function(contents, $editable) {
                                $(this).prev('input').val(contents);
                            }
                        }
                    });

                if ($('.summernote').length > 0) {
                    $('.summernote').each(function(index, value) {
                        $(this).summernote('code', $(this).data('content'));
                    });
                }

            });
        })(jQuery)
    </script>
@endsection
