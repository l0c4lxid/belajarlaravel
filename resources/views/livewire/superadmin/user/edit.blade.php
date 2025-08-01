<!-- Modal -->
<div wire:ignore.self class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">
                    <i class="fas fa-edit mr-1"></i>Edit {{$title}}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-4">
                        <label for="nama">Nama</label><span class="text-danger">*</span>
                    </div>
                    <div class="col-8">
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama"
                            placeholder="Masukkan nama lengkap" wire:model.live="nama">
                        @error('nama') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-4">
                        <label for="email">Email</label><span class="text-danger">*</span>
                    </div>
                    <div class="col-8">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            placeholder="Masukkan email lengkap" wire:model.live="email">
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-4">
                        <label for="role">Role</label><span class="text-danger">*</span>
                    </div>
                    <div class="col-8">
                        <select wire:model="role" name="role" id="role"
                            class="form-control @error('role') is-invalid @enderror">
                            <option selected>--Pilih Role---</option>
                            <option value="Super Admin">Super Admin</option>
                            <option value="Admin">Admin</option>
                        </select>
                        @error('role') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-4">
                        <label for="password">Password</label><span class="text-danger">*</span>
                    </div>
                    <div class="col-8">
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password" placeholder="Masukkan password" wire:model.live="password">
                        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-4">
                        <label for="password_confirmation">Konfirmasi Password</label><span class="text-danger">*</span>
                    </div>
                    <div class="col-8">
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                            id="password_confirmation" placeholder="Masukkan Konfirmasi Password"
                            wire:model.live="password_confirmation">
                        @error('password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>
                    Tutup</button>
                <button wire:click="update({{ $user_id }})" type="button" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit mr-1"></i>
                    Update</button>
            </div>
        </div>
    </div>
</div>