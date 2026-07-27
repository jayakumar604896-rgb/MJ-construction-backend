@extends('layouts.admin')

@section('title', 'Company Settings')
@section('page_title', 'Company Settings & Site Contact')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-sliders"></i> Edit Global Company Information</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Company Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $setting->site_name) }}" required>
                </div>

                <div class="form-group">
                    <label>Tagline</label>
                    <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $setting->tagline) }}">
                </div>

                <div class="form-group">
                    <label>Company Logo File</label>
                    <input type="file" name="logo_file" class="form-control" accept="image/*">
                    @if($setting->logo)
                        <div style="margin-top: 8px;"><img src="{{ $setting->logo }}" alt="Current Logo" style="height: 40px;"></div>
                    @endif
                </div>

                <div class="form-group">
                    <label>Contact Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $setting->phone) }}">
                </div>

                <div class="form-group">
                    <label>Contact Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $setting->email) }}">
                </div>

                <div class="form-group">
                    <label>WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}">
                </div>

                <div class="form-group">
                    <label>Working Hours</label>
                    <input type="text" name="working_hours" class="form-control" value="{{ old('working_hours', $setting->working_hours) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Office Address</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $setting->address) }}</textarea>
            </div>

            <div class="form-group">
                <label>Google Maps Embed URL</label>
                <input type="text" name="google_maps_url" class="form-control" value="{{ old('google_maps_url', $setting->google_maps_url) }}">
            </div>

            <div class="form-group">
                <label>Footer About Description (WYSIWYG Rich Text)</label>
                <textarea name="about_footer" class="form-control rich-editor" rows="4">{{ old('about_footer', $setting->about_footer) }}</textarea>
            </div>

            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Settings & Logo</button>
        </form>
    </div>
</div>
@endsection
