@extends('layouts.admin')

@section('title', 'Pricing Packages')
@section('page_title', 'Pricing & Construction Packages')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-tags"></i> Packages Management</h3>
        <button class="btn-primary" onclick="openModal('addPackageModal')"><i class="fa-solid fa-plus"></i> Add Package</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Sort</th>
                    <th>Package Name</th>
                    <th>Price / sq.ft</th>
                    <th>Badge</th>
                    <th>Popular</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($packages as $pkg)
                    <tr>
                        <td>{{ $pkg->sort_order }}</td>
                        <td><strong>{{ $pkg->name }}</strong></td>
                        <td style="color: var(--primary); font-weight: 700;">{{ $pkg->price_per_sqft }}</td>
                        <td><span style="background: #E0F2FE; color: #0369A1; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem;">{{ $pkg->badge ?? 'Standard' }}</span></td>
                        <td>{{ $pkg->is_popular ? '⭐ Yes' : 'No' }}</td>
                        <td>
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: {{ $pkg->is_active ? '#DEF7EC' : '#FDE8E8' }}; color: {{ $pkg->is_active ? '#03543F' : '#9B1C1C' }};">
                                {{ $pkg->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editPackage({{ json_encode($pkg) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.packages.destroy', $pkg->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this package?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999; padding: 20px;">No pricing packages created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addPackageModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Pricing Package</h3>
            <button class="close-btn" onclick="closeModal('addPackageModal')">&times;</button>
        </div>
        <form action="{{ route('admin.packages.store') }}" method="POST" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Package Name</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Premium Package">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Price / sq.ft</label>
                    <input type="text" name="price_per_sqft" class="form-control" required placeholder="e.g. ₹1,999">
                </div>
                <div class="form-group">
                    <label>Badge Tag</label>
                    <input type="text" name="badge" class="form-control" placeholder="e.g. Most Popular">
                </div>
            </div>

            <div class="form-group">
                <label>Tagline</label>
                <input type="text" name="tagline" class="form-control" placeholder="e.g. Premium quality finishes & teak doors">
            </div>

            <div class="form-group">
                <label>Recommended For</label>
                <input type="text" name="recommended_for" class="form-control" placeholder="e.g. Duplex Villas & Luxury Homes">
            </div>

            <div class="form-group">
                <label>Package Description (WYSIWYG Rich Text)</label>
                <textarea name="description" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="1">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_popular" id="is_popular_add" value="1">
                    <label for="is_popular_add" style="margin:0;">Featured Popular</label>
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="is_active_pkg_add" checked value="1">
                    <label for="is_active_pkg_add" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Create Package</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editPackageModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Pricing Package</h3>
            <button class="close-btn" onclick="closeModal('editPackageModal')">&times;</button>
        </div>
        <form id="editPackageForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Package Name</label>
                <input type="text" name="name" id="edit_pkg_name" class="form-control" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Price / sq.ft</label>
                    <input type="text" name="price_per_sqft" id="edit_pkg_price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Badge Tag</label>
                    <input type="text" name="badge" id="edit_pkg_badge" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label>Tagline</label>
                <input type="text" name="tagline" id="edit_pkg_tagline" class="form-control">
            </div>

            <div class="form-group">
                <label>Recommended For</label>
                <input type="text" name="recommended_for" id="edit_pkg_rec" class="form-control">
            </div>

            <div class="form-group">
                <label>Package Description (WYSIWYG Rich Text)</label>
                <textarea name="description" id="edit_pkg_desc" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" id="edit_pkg_sort" class="form-control">
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_popular" id="edit_pkg_popular" value="1">
                    <label for="edit_pkg_popular" style="margin:0;">Featured Popular</label>
                </div>
                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-top: 28px;">
                    <input type="checkbox" name="is_active" id="edit_pkg_active" value="1">
                    <label for="edit_pkg_active" style="margin:0;">Active Status</label>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Package</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editPackage(pkg) {
        document.getElementById('editPackageForm').action = '/admin/packages/' + pkg.id;
        document.getElementById('edit_pkg_name').value = pkg.name || '';
        document.getElementById('edit_pkg_price').value = pkg.price_per_sqft || '';
        document.getElementById('edit_pkg_badge').value = pkg.badge || '';
        document.getElementById('edit_pkg_tagline').value = pkg.tagline || '';
        document.getElementById('edit_pkg_rec').value = pkg.recommended_for || '';
        document.getElementById('edit_pkg_desc').value = pkg.description || '';
        document.getElementById('edit_pkg_sort').value = pkg.sort_order || 1;
        document.getElementById('edit_pkg_popular').checked = pkg.is_popular ? true : false;
        document.getElementById('edit_pkg_active').checked = pkg.is_active ? true : false;
        openModal('editPackageModal');
    }
</script>
@endsection
