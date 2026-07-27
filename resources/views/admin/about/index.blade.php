@extends('layouts.admin')

@section('title', 'About Section Content')
@section('page_title', 'About Us & Company Statistics')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-address-card"></i> About Us Section Content</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.about.update') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Main Section Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $about->title) }}" required>
                </div>
                <div class="form-group">
                    <label>Subtitle Header</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $about->subtitle) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Primary Overview Description (WYSIWYG Rich Text)</label>
                <textarea name="main_description" class="form-control rich-editor" rows="4">{{ old('main_description', $about->main_description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Secondary / Engineering Quality Description (WYSIWYG Rich Text)</label>
                <textarea name="secondary_description" class="form-control rich-editor" rows="3">{{ old('secondary_description', $about->secondary_description) }}</textarea>
            </div>

            <h4 style="margin: 20px 0 14px; color: var(--dark-bg);">Company Counter Statistics</h4>
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                <div class="form-group">
                    <label>Years of Experience</label>
                    <input type="number" name="years_experience" class="form-control" value="{{ old('years_experience', $about->years_experience) }}" required>
                </div>
                <div class="form-group">
                    <label>Completed Projects</label>
                    <input type="number" name="completed_projects" class="form-control" value="{{ old('completed_projects', $about->completed_projects) }}" required>
                </div>
                <div class="form-group">
                    <label>Happy Clients</label>
                    <input type="number" name="happy_clients" class="form-control" value="{{ old('happy_clients', $about->happy_clients) }}" required>
                </div>
                <div class="form-group">
                    <label>Expert Engineers & Workers</label>
                    <input type="number" name="expert_workers" class="form-control" value="{{ old('expert_workers', $about->expert_workers) }}" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 10px;">
                <div class="form-group">
                    <label>Mission Statement (WYSIWYG Rich Text)</label>
                    <textarea name="mission" class="form-control rich-editor" rows="3">{{ old('mission', $about->mission) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Vision Statement (WYSIWYG Rich Text)</label>
                    <textarea name="vision" class="form-control rich-editor" rows="3">{{ old('vision', $about->vision) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Update About Section</button>
        </form>
    </div>
</div>
@endsection
