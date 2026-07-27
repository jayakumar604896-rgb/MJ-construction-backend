@extends('layouts.admin')

@section('title', 'Roles & Permissions')
@section('page_title', 'Roles & Permissions Access Control')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-user-shield"></i> User Roles & Module Permissions</h3>
        <button class="btn-primary" onclick="openModal('addRoleModal')"><i class="fa-solid fa-plus"></i> Add New Role</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Role Name</th>
                    <th>Description</th>
                    <th>Assigned Permissions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td><strong>{{ $role->name }}</strong></td>
                        <td>{{ $role->description ?? 'N/A' }}</td>
                        <td>
                            @foreach($role->permissions as $p)
                                <span style="background: #E0F2FE; color: #0369A1; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem; display: inline-block; margin: 2px;">
                                    {{ $p->name }}
                                </span>
                            @endforeach
                        </td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editRole({{ json_encode($role) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            @if($role->name !== 'Super Admin')
                                <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Delete this role?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999; padding: 20px;">No roles created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addRoleModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Role</h3>
            <button class="close-btn" onclick="closeModal('addRoleModal')">&times;</button>
        </div>
        <form action="{{ route('admin.roles.store') }}" method="POST" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Role Name</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Project Manager">
            </div>

            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" class="form-control" placeholder="Role description">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 10px;">Select Permissions</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; max-height: 180px; overflow-y: auto; border: 1px solid #DDD; padding: 12px; border-radius: 6px;">
                    @foreach($permissions as $perm)
                        <label style="font-size: 0.85rem; display: flex; align-items: center; gap: 6px; font-weight: normal; cursor: pointer;">
                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}">
                            {{ $perm->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Create Role</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editRoleModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Role</h3>
            <button class="close-btn" onclick="closeModal('editRoleModal')">&times;</button>
        </div>
        <form id="editRoleForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Role Name</label>
                <input type="text" name="name" id="edit_role_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" id="edit_role_desc" class="form-control">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 10px;">Select Permissions</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; max-height: 180px; overflow-y: auto; border: 1px solid #DDD; padding: 12px; border-radius: 6px;">
                    @foreach($permissions as $perm)
                        <label style="font-size: 0.85rem; display: flex; align-items: center; gap: 6px; font-weight: normal; cursor: pointer;">
                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="edit-perm-check" id="edit_perm_{{ $perm->id }}">
                            {{ $perm->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Role</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editRole(role) {
        document.getElementById('editRoleForm').action = '/admin/roles/' + role.id;
        document.getElementById('edit_role_name').value = role.name || '';
        document.getElementById('edit_role_desc').value = role.description || '';

        const assignedIds = role.permissions.map(p => p.id);
        document.querySelectorAll('.edit-perm-check').forEach(chk => {
            chk.checked = assignedIds.includes(parseInt(chk.value));
        });

        openModal('editRoleModal');
    }
</script>
@endsection
