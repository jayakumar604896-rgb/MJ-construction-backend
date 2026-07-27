@extends('layouts.admin')

@section('title', 'Social Media Modules')
@section('page_title', 'Social Media Links & Platforms')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-share-nodes"></i> Social Media Links Management</h3>
        <button class="btn-primary" onclick="openModal('addSocialModal')"><i class="fa-solid fa-plus"></i> Add Social Link</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Sort</th>
                    <th>Platform</th>
                    <th>Icon Class</th>
                    <th>Target URL</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($socials as $s)
                    <tr>
                        <td>{{ $s->sort_order }}</td>
                        <td><strong><i class="{{ $s->icon ?? 'fa-solid fa-link' }}" style="color: var(--primary); margin-right: 6px;"></i> {{ $s->platform }}</strong></td>
                        <td><code>{{ $s->icon ?? 'N/A' }}</code></td>
                        <td><a href="{{ $s->url }}" target="_blank">{{ $s->url }}</a></td>
                        <td>
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: {{ $s->is_active ? '#DEF7EC' : '#FDE8E8' }}; color: {{ $s->is_active ? '#03543F' : '#9B1C1C' }};">
                                {{ $s->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editSocial({{ json_encode($s) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.social.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Delete this social link?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No social media links added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addSocialModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Social Link</h3>
            <button class="close-btn" onclick="closeModal('addSocialModal')">&times;</button>
        </div>
        <form action="{{ route('admin.social.store') }}" method="POST" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Platform Name</label>
                <input type="text" name="platform" class="form-control" required placeholder="e.g. Facebook, Instagram, LinkedIn">
            </div>

            <div class="form-group">
                <label>Target URL</label>
                <input type="url" name="url" class="form-control" required placeholder="https://facebook.com/yourpage">
            </div>

            <div class="form-group">
                <label>Icon Class (Font Awesome)</label>
                <input type="text" name="icon" class="form-control" placeholder="e.g. fa-brands fa-facebook">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="1">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="is_active_soc_add" checked value="1">
                    <label for="is_active_soc_add" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Add Social Link</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editSocialModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Social Link</h3>
            <button class="close-btn" onclick="closeModal('editSocialModal')">&times;</button>
        </div>
        <form id="editSocialForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Platform Name</label>
                <input type="text" name="platform" id="edit_soc_plat" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Target URL</label>
                <input type="url" name="url" id="edit_soc_url" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Icon Class (Font Awesome)</label>
                <input type="text" name="icon" id="edit_soc_icon" class="form-control">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" id="edit_soc_sort" class="form-control">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="edit_soc_active" value="1">
                    <label for="edit_soc_active" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Social Link</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editSocial(s) {
        document.getElementById('editSocialForm').action = '/admin/social-media/' + s.id;
        document.getElementById('edit_soc_plat').value = s.platform || '';
        document.getElementById('edit_soc_url').value = s.url || '';
        document.getElementById('edit_soc_icon').value = s.icon || '';
        document.getElementById('edit_soc_sort').value = s.sort_order || 1;
        document.getElementById('edit_soc_active').checked = s.is_active ? true : false;
        openModal('editSocialModal');
    }
</script>
@endsection
