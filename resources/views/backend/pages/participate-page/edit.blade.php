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
                        <h4 class="header-title text-center">Participate Section Settings</h4>

                        {{-- <form action="{{ route('backend.pages.participate-page.update', $participate->id) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Title -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" id="title" name="title" class="form-control"
                                            value="{{ old('title', $participate->title) }}">
                                    </div>
                                </div>

                                <!-- Subtitle -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sub_title" class="form-label">Subtitle</label>
                                        <input type="text" id="sub_title" name="sub_title" class="form-control"
                                            value="{{ old('sub_title', $participate->sub_title) }}">
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea id="description" name="description" class="form-control summernote" rows="5">{{ old('description', $participate->description) }}</textarea>
                                    </div>
                                </div>

                                <!-- Image (Optional) -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="participate_image" class="form-label">Image</label>
                                        <input type="file" id="participate_image" name="participate_image"
                                            class="form-control">
                                        @if ($participate->participate_image)
                                            <img src="{{ asset('uploads/images/' . $participate->participate_image) }}"
                                                alt="Current Image" class="mt-2" style="max-width: 200px;">
                                        @endif
                                    </div>
                                </div>

                                <!-- Button -->
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary mt-3 px-4">Update</button>
                                </div>
                            </div>
                        </form> --}}
                        <?php
                        
                        ?>
                        <form action="{{ route('backend.pages.participate-page.update', $participate->id) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    {{-- heading --}}
                                    <div class="mb-3">
                                        <label for="participate_heading" class="form-label">Participate Heading</label>
                                        <input type="text" id="participate_heading" name="participate_heading"
                                            class="form-control"
                                            value="{{ old('participate_heading', $participate->participate_heading) }}">
                                    </div>

                                    {{-- title --}}
                                    <div class="mb-3">
                                        <label for="participate_title" class="form-label">Participate Title</label>
                                        <input type="text" id="participate_title" name="participate_title"
                                            class="form-control"
                                            value="{{ old('participate_title', $participate->participate_title) }}">
                                    </div>

                                    {{-- subtitle --}}
                                    <div class="mb-3">
                                        <label for="participate_sub_title" class="form-label">Participate Subtitle</label>
                                        <input type="text" id="participate_sub_title" name="participate_sub_title"
                                            class="form-control"
                                            value="{{ old('participate_sub_title', $participate->participate_sub_title) }}">
                                    </div>

                                    {{-- description --}}
                                    <div class="mb-3">
                                        <label for="participate_description" class="form-label">Participate
                                            Description</label>
                                        <textarea id="participate_description" name="participate_description" class="form-control summernote" rows="5">{{ old('participate_description', $participate->participate_description) }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    {{-- why visit subtitle --}}
                                    <div class="mb-3">
                                        <label for="whyvisit_sub_title" class="form-label">Why Visit Subtitle</label>
                                        <input type="text" id="whyvisit_sub_title" name="whyvisit_sub_title"
                                            class="form-control"
                                            value="{{ old('whyvisit_sub_title', $participate->whyvisit_sub_title) }}">
                                    </div>

                                    {{-- why visit description --}}
                                    <div class="mb-3">
                                        <label for="whyvisit_description" class="form-label">Why Visit Description</label>
                                        <textarea id="whyvisit_description" name="whyvisit_description" class="form-control summernote" rows="5">{{ old('whyvisit_description', $participate->whyvisit_description) }}</textarea>
                                    </div>

                                    {{-- image --}}
                                    <div class="mb-3">
                                        <label for="participate_image" class="form-label">Participate Image</label>
                                        <input type="file" id="participate_image" name="participate_image"
                                            class="form-control">
                                        @if ($participate->participate_image)
                                            <img src="{{ asset('uploads/images/' . $participate->participate_image) }}"
                                                alt="Image" class="mt-2" width="120">
                                        @endif
                                    </div>
                                </div>

                                <!-- Button -->
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary mt-3 px-4">
                                        Update
                                    </button>
                                </div>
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
