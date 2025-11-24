    @extends('template.app')

    @section('content')
    <div class="container mt-5">
        <h5>Edit Staff/Admin</h5>

        <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" class="form-control" name="name" value="{{ old('name', $staff->name) }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email', $staff->email) }}">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Password (kosongkan jika tidak ingin diubah)</label>
                <input type="password" class="form-control" name="password">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="staff" {{ $staff->role == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admin" {{ $staff->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
    @endsection
