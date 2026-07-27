@extends('layouts.admin')

@section('title', 'Testimonials')
@section('page_title', 'Client Testimonials Management')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-quote-left"></i> Client Reviews & Testimonials</h3>
        <button class="btn-primary" onclick="openModal('addTestimonialModal')"><i class="fa-solid fa-plus"></i> Add Testimonial</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Avatar</th>
                    <th>Client Name</th>
                    <th>Designation / Location</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $t)
                    <tr>
                        <td>
                            @if($t->avatar)
                                <img src="{{ $t->avatar }}" alt="{{ $t->client_name }}" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                            @else
                                <span style="color: #999; font-size: 0.8rem;">No Avatar</span>
                            @endif
                        </td>
                        <td><strong>{{ $t->client_name }}</strong></td>
                        <td>{{ $t->designation_location ?? 'N/A' }}</td>
                        <td style="color: #F59E0B; font-weight: bold;">{{ str_repeat('★', $t->rating) }}</td>
                        <td>
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: {{ $t->is_active ? '#DEF7EC' : '#FDE8E8' }}; color: {{ $t->is_active ? '#03543F' : '#9B1C1C' }};">
                                {{ $t->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editTestimonial({{ json_encode($t) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.testimonials.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Delete this testimonial?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No testimonials added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addTestimonialModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Testimonial</h3>
            <button class="close-btn" onclick="closeModal('addTestimonialModal')">&times;</button>
        </div>
        <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Client Name</label>
                <input type="text" name="client_name" class="form-control" required placeholder="e.g. K. Rajesh">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Designation / Location</label>
                    <input type="text" name="designation_location" class="form-control" placeholder="e.g. Villa Owner, Phase 2">
                </div>
                <div class="form-group">
                    <label>Rating (1 - 5 Stars)</label>
                    <select name="rating" class="form-control" required>
                        <option value="5">5 Stars ★★★★★</option>
                        <option value="4">4 Stars ★★★★</option>
                        <option value="3">3 Stars ★★★</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Client Avatar Image File Upload</label>
                <input type="file" name="avatar_file" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label>Project Type</label>
                <input type="text" name="project_type" class="form-control" placeholder="e.g. Residential Villa Construction">
            </div>

            <div class="form-group">
                <label>Review Comment (WYSIWYG Rich Text)</label>
                <textarea name="comment" class="form-control rich-editor" rows="4" required></textarea>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="is_active" id="is_active_t_add" checked value="1">
                <label for="is_active_t_add" style="margin:0;">Active Status</label>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Add Testimonial</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editTestimonialModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Testimonial</h3>
            <button class="close-btn" onclick="closeModal('editTestimonialModal')">&times;</button>
        </div>
        <form id="editTestimonialForm" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Client Name</label>
                <input type="text" name="client_name" id="edit_t_name" class="form-control" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Designation / Location</label>
                    <input type="text" name="designation_location" id="edit_t_desig" class="form-control">
                </div>
                <div class="form-group">
                    <label>Rating (1 - 5 Stars)</label>
                    <select name="rating" id="edit_t_rating" class="form-control" required>
                        <option value="5">5 Stars ★★★★★</option>
                        <option value="4">4 Stars ★★★★</option>
                        <option value="3">3 Stars ★★★</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Client Avatar Image File Upload (optional update)</label>
                <input type="file" name="avatar_file" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label>Project Type</label>
                <input type="text" name="project_type" id="edit_t_proj" class="form-control">
            </div>

            <div class="form-group">
                <label>Review Comment (WYSIWYG Rich Text)</label>
                <textarea name="comment" id="edit_t_comment" class="form-control rich-editor" rows="4" required></textarea>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="is_active" id="edit_t_active" value="1">
                <label for="edit_t_active" style="margin:0;">Active Status</label>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Testimonial</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editTestimonial(t) {
        document.getElementById('editTestimonialForm').action = '/admin/testimonials/' + t.id;
        document.getElementById('edit_t_name').value = t.client_name || '';
        document.getElementById('edit_t_desig').value = t.designation_location || '';
        document.getElementById('edit_t_rating').value = t.rating || 5;
        document.getElementById('edit_t_proj').value = t.project_type || '';
        document.getElementById('edit_t_comment').value = t.comment || '';
        document.getElementById('edit_t_active').checked = t.is_active ? true : false;
        openModal('editTestimonialModal');
    }
</script>
@endsection
