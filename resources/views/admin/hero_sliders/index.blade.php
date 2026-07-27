@extends('layouts.admin')

@section('title', 'Hero Sliders')
@section('page_title', 'Hero Banner Sliders')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-images"></i> Home Hero Banners</h3>
        <button class="btn-primary" onclick="openModal('addSliderModal')"><i class="fa-solid fa-plus"></i> Add Slide Banner</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Sort</th>
                    <th>Title</th>
                    <th>CTA Button</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sliders as $slider)
                    <tr>
                        <td>
                            @if($slider->image)
                                <img src="{{ $slider->image }}" alt="Slide" style="width: 60px; height: 36px; object-fit: cover; border-radius: 4px;">
                            @else
                                <span style="color: #999; font-size: 0.8rem;">No Image</span>
                            @endif
                        </td>
                        <td>{{ $slider->sort_order }}</td>
                        <td><strong>{{ $slider->title }}</strong></td>
                        <td><span style="background: rgba(240, 101, 41, 0.1); color: var(--primary); padding: 2px 8px; border-radius: 4px;">{{ $slider->cta_text }}</span></td>
                        <td>
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: {{ $slider->is_active ? '#DEF7EC' : '#FDE8E8' }}; color: {{ $slider->is_active ? '#03543F' : '#9B1C1C' }};">
                                {{ $slider->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editSlider({{ json_encode($slider) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.hero_sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Delete this slide?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No slides added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addSliderModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Hero Banner Slide</h3>
            <button class="close-btn" onclick="closeModal('addSliderModal')">&times;</button>
        </div>
        <form action="{{ route('admin.hero_sliders.store') }}" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Slide Title</label>
                <input type="text" name="title" class="form-control" required placeholder="Building Tomorrow with Structural Precision">
            </div>

            <div class="form-group">
                <label>Subtitle Description (WYSIWYG Rich Text)</label>
                <textarea name="subtitle" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>CTA Button Text</label>
                    <input type="text" name="cta_text" class="form-control" value="Explore Services">
                </div>
                <div class="form-group">
                    <label>CTA Link Target</label>
                    <input type="text" name="cta_url" class="form-control" value="/services">
                </div>
            </div>

            <div class="form-group">
                <label>Banner Image File Upload</label>
                <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="1">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="is_active_hs_add" checked value="1">
                    <label for="is_active_hs_add" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Upload & Create Slide</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editSliderModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Hero Banner Slide</h3>
            <button class="close-btn" onclick="closeModal('editSliderModal')">&times;</button>
        </div>
        <form id="editSliderForm" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Slide Title</label>
                <input type="text" name="title" id="edit_hs_title" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Subtitle Description (WYSIWYG Rich Text)</label>
                <textarea name="subtitle" id="edit_hs_sub" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>CTA Button Text</label>
                    <input type="text" name="cta_text" id="edit_hs_cta" class="form-control">
                </div>
                <div class="form-group">
                    <label>CTA Link Target</label>
                    <input type="text" name="cta_url" id="edit_hs_url" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label>Banner Image File Upload (optional update)</label>
                <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" id="edit_hs_sort" class="form-control">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="edit_hs_active" value="1">
                    <label for="edit_hs_active" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Slide Banner</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editSlider(s) {
        document.getElementById('editSliderForm').action = '/admin/hero-sliders/' + s.id;
        document.getElementById('edit_hs_title').value = s.title || '';
        document.getElementById('edit_hs_sub').value = s.subtitle || '';
        document.getElementById('edit_hs_cta').value = s.cta_text || '';
        document.getElementById('edit_hs_url').value = s.cta_url || '';
        document.getElementById('edit_hs_sort').value = s.sort_order || 1;
        document.getElementById('edit_hs_active').checked = s.is_active ? true : false;
        openModal('editSliderModal');
    }
</script>
@endsection
