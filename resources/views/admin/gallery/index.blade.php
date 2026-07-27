@extends('layouts.admin')

@section('title', 'Gallery Management')
@section('page_title', 'Portfolio & Gallery Projects')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-camera"></i> Project Portfolio Items</h3>
        <button class="btn-primary" onclick="openModal('addGalleryModal')"><i class="fa-solid fa-plus"></i> Add Gallery Project</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Project Title</th>
                    <th>Category</th>
                    <th>Client Name</th>
                    <th>Location</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>
                            @if($item->image)
                                <img src="{{ $item->image }}" alt="{{ $item->title }}" style="width: 50px; height: 40px; object-fit: cover; border-radius: 4px;">
                            @else
                                <span style="color: #999; font-size: 0.8rem;">No Image</span>
                            @endif
                        </td>
                        <td><strong>{{ $item->title }}</strong></td>
                        <td><span style="background: #F3F4F6; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">{{ ucfirst($item->category) }}</span></td>
                        <td>{{ $item->client_name ?? 'N/A' }}</td>
                        <td>{{ $item->location ?? 'N/A' }}</td>
                        <td>{{ $item->project_year ?? 'N/A' }}</td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editGallery({{ json_encode($item) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this gallery project?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999; padding: 20px;">No gallery items added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addGalleryModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Gallery Project</h3>
            <button class="close-btn" onclick="closeModal('addGalleryModal')">&times;</button>
        </div>
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Project Title</label>
                <input type="text" name="title" class="form-control" required placeholder="e.g. Modern Luxury Duplex Villa">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="interior">Interior</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Project Year</label>
                    <input type="text" name="project_year" class="form-control" placeholder="2025">
                </div>
            </div>

            <div class="form-group">
                <label>Project Image File Upload</label>
                <input type="file" name="image_file" class="form-control" accept="image/*" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Client Name</label>
                    <input type="text" name="client_name" class="form-control" placeholder="e.g. Dr. R. Sharma">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" placeholder="e.g. Green Valley Enclave">
                </div>
            </div>

            <div class="form-group">
                <label>Project Description (WYSIWYG Rich Text)</label>
                <textarea name="description" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Upload & Add Project</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editGalleryModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Gallery Project</h3>
            <button class="close-btn" onclick="closeModal('editGalleryModal')">&times;</button>
        </div>
        <form id="editGalleryForm" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Project Title</label>
                <input type="text" name="title" id="edit_gal_title" class="form-control" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" id="edit_gal_cat" class="form-control" required>
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="interior">Interior</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Project Year</label>
                    <input type="text" name="project_year" id="edit_gal_year" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label>Project Image File Upload (optional update)</label>
                <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Client Name</label>
                    <input type="text" name="client_name" id="edit_gal_client" class="form-control">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" id="edit_gal_loc" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label>Project Description (WYSIWYG Rich Text)</label>
                <textarea name="description" id="edit_gal_desc" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Gallery Project</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editGallery(item) {
        document.getElementById('editGalleryForm').action = '/admin/gallery/' + item.id;
        document.getElementById('edit_gal_title').value = item.title || '';
        document.getElementById('edit_gal_cat').value = item.category || 'residential';
        document.getElementById('edit_gal_year').value = item.project_year || '';
        document.getElementById('edit_gal_client').value = item.client_name || '';
        document.getElementById('edit_gal_loc').value = item.location || '';
        document.getElementById('edit_gal_desc').value = item.description || '';
        openModal('editGalleryModal');
    }
</script>
@endsection
