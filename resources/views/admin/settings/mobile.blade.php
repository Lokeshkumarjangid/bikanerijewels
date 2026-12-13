@extends('admin.layouts.app')

@section('title', 'General Settings')

@section('content')
<style>
.image-upload-card {
    position: relative;
    width: 100%;
    height: 250px;
    border: 2px dashed #ced4da;
    border-radius: 10px;
    background: #f8f9fa;
    cursor: pointer;
    transition: .3s;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-upload-card:hover {
    border-color: #007bff;
    background: #f1f8ff;
}

.image-upload-card .image-preview {
    display: none;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

.image-upload-card.active .image-preview {
    display: block;
}

.image-upload-card.active .image-upload-body {
    display: none;
}

.image-upload-body {
    text-align: center;
    color: #6c757d;
}

.image-upload-body i {
    font-size: 35px;
    margin-bottom: 10px;
}

.image-upload-body h6 {
    margin-bottom: 5px;
}

.image-upload-body p {
    margin: 0;
    font-size: 13px;
}
</style>

<div class="content-header">
    <div class="container-fluid">
        <h1>Mobile Collection Tiles and Banner Solt</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card card-primary">
            <div class="card-header">
               
            </div>

            <form action="{{ route('settingmobileupdate') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="card card-outline card-success mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Collection Tiles</h5>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                @php
                                    $collectionTiles = [
                                        'mobile_collection_first' => 'Collection Tiles First',
                                        'mobile_collection_secound' => 'Collection Tiles Second',
                                        'mobile_collection_third' => 'Collection Tiles Third',
                                        'mobile_collection_four' => 'Collection Tiles Four',
                                        'mobile_collection_five' => 'Collection Tiles Five',
                                        'mobile_collection_sex' => 'Collection Tiles Six',
                                    ];
                                @endphp

                                @foreach($collectionTiles as $key => $title)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ $title }}</label>

                                            <input type="file"
                                                name="{{ $key }}"
                                                id="{{ $key }}"
                                                class="d-none image-input"
                                                accept="image/*">

                                            <div class="image-upload-card {{ !empty($setting[$key]['value']) ? 'active' : '' }}"
                                                data-input="{{ $key }}">

                                                <img class="image-preview"
                                                    id="preview_{{ $key }}"
                                                    src="{{ !empty($setting[$key]['value']) ? asset('storage/'.$setting[$key]['value']) : '' }}"
                                                    alt="{{ $title }}">

                                                <div class="image-upload-body">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <h6>Click to Upload</h6>
                                                    <p>PNG JPG</p>
                                                </div>

                                            </div>

                                            @error($key)
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>


                    {{-- BANNER SLOTS --}}
                    <div class="card card-outline card-warning mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Banner Slots</h5>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                @php
                                    $bannerSlots = [
                                        'mobile_banner_solt_first' => 'Banner Slot First',
                                        'mobile_banner_solt_secound' => 'Banner Slot Second',
                                        'mobile_banner_solt_third' => 'Banner Slot Third',
                                    ];
                                @endphp

                                @foreach($bannerSlots as $key => $title)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ $title }}</label>

                                            <input type="file"
                                                name="{{ $key }}"
                                                id="{{ $key }}"
                                                class="d-none image-input"
                                                accept="image/*">

                                            <div class="image-upload-card {{ !empty($setting[$key]['value']) ? 'active' : '' }}"
                                                data-input="{{ $key }}">

                                                <img class="image-preview"
                                                    id="preview_{{ $key }}"
                                                    src="{{ !empty($setting[$key]['value']) ? asset('storage/'.$setting[$key]['value']) : '' }}"
                                                    alt="{{ $title }}">

                                                <div class="image-upload-body">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <h6>Click to Upload</h6>
                                                    <p>PNG JPG</p>
                                                </div>

                                            </div>

                                            @error($key)
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>

            </form>

        </div>

    </div>
</section>

@endsection
@section('scripts')
<script>
$(function () {
    // Summernote
    $('#summernote').summernote();
    $('#summernotefourth').summernote();
    $('#summernoteeight').summernote();
})
// $(document).ready(function(){
//         $('.image-upload-card').click(function(){
//             let input=$(this).data('input');
//             $('#'+input).click();
//         });
//    });

$(document).ready(function () {

    // Open file selector
    $('.image-upload-card').on('click', function () {

        let inputId = $(this).data('input');

        $('#' + inputId).trigger('click');
    });


    // Image preview
    $('.image-input').on('change', function () {

        let input = this;

        if (input.files && input.files[0]) {

            let reader = new FileReader();

            reader.onload = function (e) {

                let previewId = '#preview_' + input.id;

                $(previewId)
                    .attr('src', e.target.result)
                    .show();

                $(previewId)
                    .closest('.image-upload-card')
                    .addClass('active');
            };

            reader.readAsDataURL(input.files[0]);
        }
    });

});

</script>
@endsection