@extends('layouts.admin')

@section('title', 'Services Management')
@section('page_title', 'Services Module Management')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-helmet-safety"></i> Construction & Engineering Services</h3>
        <button class="btn-primary" onclick="openModal('addServiceModal')"><i class="fa-solid fa-plus"></i> Add New Service</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Sort</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Timeline</th>
                    <th>Cost Range</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td>{{ $service->sort_order }}</td>
                        <td><strong>{{ $service->title }}</strong></td>
                        <td>{{ $service->category }}</td>
                        <td>{{ $service->est_timeline ?? 'N/A' }}</td>
                        <td>{{ $service->cost_per_sqft_range ?? 'N/A' }}</td>
                        <td>
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: {{ $service->is_active ? '#DEF7EC' : '#FDE8E8' }}; color: {{ $service->is_active ? '#03543F' : '#9B1C1C' }};">
                                {{ $service->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editService({{ json_encode($service) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999; padding: 20px;">No services created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addServiceModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Service</h3>
            <button class="close-btn" onclick="closeModal('addServiceModal')">&times;</button>
        </div>
        <form action="{{ route('admin.services.store') }}" method="POST" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Service Title</label>
                <input type="text" name="title" class="form-control" required placeholder="e.g. Building Construction">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" class="form-control" placeholder="e.g. Turnkey Construction">
            </div>

            <div class="form-group">
                <label>Short Description (WYSIWYG Rich Text)</label>
                <textarea name="short_desc" class="form-control rich-editor" rows="2" placeholder="Brief summary for service card"></textarea>
            </div>

            <div class="form-group">
                <label>Full Description (WYSIWYG Rich Text)</label>
                <textarea name="full_desc" class="form-control rich-editor" rows="4" placeholder="Detailed service description"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Estimated Timeline</label>
                    <input type="text" name="est_timeline" class="form-control" placeholder="e.g. 6 - 12 Months">
                </div>
                <div class="form-group">
                    <label>Cost Range / sq.ft</label>
                    <input type="text" name="cost_per_sqft_range" class="form-control" placeholder="e.g. ₹1,650 - ₹2,450 / sq.ft">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="1">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="is_active_add" checked value="1">
                    <label for="is_active_add" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Create Service</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editServiceModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Service</h3>
            <button class="close-btn" onclick="closeModal('editServiceModal')">&times;</button>
        </div>
        <form id="editServiceForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Service Title</label>
                <input type="text" name="title" id="edit_title" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" id="edit_category" class="form-control">
            </div>

            <div class="form-group">
                <label>Short Description (WYSIWYG Rich Text)</label>
                <textarea name="short_desc" id="edit_short_desc" class="form-control rich-editor" rows="2"></textarea>
            </div>

            <div class="form-group">
                <label>Full Description (WYSIWYG Rich Text)</label>
                <textarea name="full_desc" id="edit_full_desc" class="form-control rich-editor" rows="4"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Estimated Timeline</label>
                    <input type="text" name="est_timeline" id="edit_est_timeline" class="form-control">
                </div>
                <div class="form-group">
                    <label>Cost Range / sq.ft</label>
                    <input type="text" name="cost_per_sqft_range" id="edit_cost_per_sqft_range" class="form-control">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" id="edit_sort_order" class="form-control">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1">
                    <label for="edit_is_active" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Service</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editService(service) {
        document.getElementById('editServiceForm').action = '/admin/services/' + service.id;
        document.getElementById('edit_title').value = service.title || '';
        document.getElementById('edit_category').value = service.category || '';
        document.getElementById('edit_short_desc').value = service.short_desc || '';
        document.getElementById('edit_full_desc').value = service.full_desc || '';
        document.getElementById('edit_est_timeline').value = service.est_timeline || '';
        document.getElementById('edit_cost_per_sqft_range').value = service.cost_per_sqft_range || '';
        document.getElementById('edit_sort_order').value = service.sort_order || 1;
        document.getElementById('edit_is_active').checked = service.is_active ? true : false;
        openModal('editServiceModal');
    }
</script>
@endsection
