
@extends('admin.layouts.app')

@section('title', 'Mobile Announcement Bar')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h1>Mobile Announcement Bar</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Mobile Announcement Bar Settings</h3>
            </div>

            <form action="{{ route('annoucementbarupdate') }}" method="POST">
                @csrf

                <div class="card-body">

                    <div class="form-group">
                        <label>Mobile Announcement Bar Text</label>

                        <textarea
                            name="mobile_annoucementbar"
                            class="form-control"
                            rows="5"
                            placeholder="Enter mobile announcement bar text..."
                        >{{ $setting->value ?? '' }}</textarea>

                        @error('mobile_annoucementbar')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        Save Settings
                    </button>
                </div>

            </form>
        </div>

    </div>
</section>

@endsection
