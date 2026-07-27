@extends('layouts.admin')

@section('title', 'Brands & Partners')
@section('page_title', 'Material Brands & Partner Logos')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-handshake"></i> Partner Brand Logos</h3>
        <button class="btn-primary" onclick="openModal('addBrandModal')"><i class="fa-solid fa-plus"></i> Add Brand</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Logo</th>
                    <th>Sort</th>
                    <th>Brand Name</th>
                    <th>Website URL</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $b)
                    <tr>
                        <td>
                            @if($b->logo)
                                <img src="{{ $b->logo }}" alt="{{ $b->name }}" style="height: 30px; object-fit: contain;">
                            @else
                                <span style="color: #999; font-size: 0.8rem;">No Logo</span>
                            @endif
                        </td>
                        <td>{{ $b->sort_order }}</td>
                        <td><strong>{{ $b->name }}</strong></td>
                        <td>{{ $b->website_url ?? 'N/A' }}</td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editBrand({{ json_encode($b) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.brands.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Delete brand?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999; padding: 20px;">No brands created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addBrandModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Brand</h3>
            <button class="close-btn" onclick="closeModal('addBrandModal')">&times;</button>
        </div>
        <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Brand Name</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. UltraTech Cement">
            </div>

            <div class="form-group">
                <label>Brand Logo File Upload</label>
                <input type="file" name="logo_file" class="form-control" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Website URL (optional)</label>
                <input type="text" name="website_url" class="form-control" placeholder="https://ultratechcement.com">
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="1">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Upload Logo & Add Brand</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editBrandModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Brand</h3>
            <button class="close-btn" onclick="closeModal('editBrandModal')">&times;</button>
        </div>
        <form id="editBrandForm" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Brand Name</label>
                <input type="text" name="name" id="edit_b_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Brand Logo File Upload (optional update)</label>
                <input type="file" name="logo_file" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label>Website URL (optional)</label>
                <input type="text" name="website_url" id="edit_b_url" class="form-control">
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" id="edit_b_sort" class="form-control">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Brand</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editBrand(b) {
        document.getElementById('editBrandForm').action = '/admin/brands/' + b.id;
        document.getElementById('edit_b_name').value = b.name || '';
        document.getElementById('edit_b_url').value = b.website_url || '';
        document.getElementById('edit_b_sort').value = b.sort_order || 1;
        openModal('editBrandModal');
    }
</script>
@endsection
