<div class="form-grid">
    <div class="form-group">
        <label for="nis" class="form-label">
            Nomor Induk Siswa (NIS) <span class="required-mark">*</span>
        </label>
        <input
            type="text"
            id="nis"
            name="nis"
            value="{{ old('nis', $siswa->nis ?? '') }}"
            class="form-control tabular @error('nis') is-invalid @enderror"
            inputmode="numeric"
            pattern="[0-9]+"
            minlength="4"
            maxlength="20"
            placeholder="Contoh: 2026010007"
            title="NIS harus berupa angka saja (4-20 digit)"
            required
        >
        @error('nis')
            <span class="form-error">{{ $message }}</span>
        @else
            <span class="form-hint">
                Wajib angka saja (4–20 digit), bersifat unik sebagai Primary Key (tidak boleh sama dengan siswa lain).
            </span>
        @enderror
    </div>

    <div class="form-group">
        <label for="nama_lengkap" class="form-label">
            Nama Lengkap <span class="required-mark">*</span>
        </label>
        <input
            type="text"
            id="nama_lengkap"
            name="nama_lengkap"
            value="{{ old('nama_lengkap', $siswa->nama_lengkap ?? '') }}"
            class="form-control @error('nama_lengkap') is-invalid @enderror"
            maxlength="150"
            placeholder="Masukkan nama lengkap siswa"
            required
        >
        @error('nama_lengkap')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="jenis_kelamin" class="form-label">
            Jenis Kelamin <span class="required-mark">*</span>
        </label>
        <select
            id="jenis_kelamin"
            name="jenis_kelamin"
            class="form-control @error('jenis_kelamin') is-invalid @enderror"
            required
        >
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'Laki-laki')>Laki-laki</option>
            <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'Perempuan')>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="tempat_lahir" class="form-label">
            Tempat Lahir <span class="required-mark">*</span>
        </label>
        <input
            type="text"
            id="tempat_lahir"
            name="tempat_lahir"
            value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}"
            class="form-control @error('tempat_lahir') is-invalid @enderror"
            maxlength="100"
            placeholder="Contoh: Bandung"
            required
        >
        @error('tempat_lahir')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="tanggal_lahir" class="form-label">
            Tanggal Lahir <span class="required-mark">*</span>
        </label>
        <input
            type="date"
            id="tanggal_lahir"
            name="tanggal_lahir"
            value="{{ old('tanggal_lahir', isset($siswa) ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}"
            class="form-control tabular @error('tanggal_lahir') is-invalid @enderror"
            max="{{ date('Y-m-d') }}"
            required
        >
        @error('tanggal_lahir')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="nomor_telepon" class="form-label">
            Nomor Telepon <span class="required-mark">*</span>
        </label>
        <input
            type="text"
            id="nomor_telepon"
            name="nomor_telepon"
            value="{{ old('nomor_telepon', $siswa->nomor_telepon ?? '') }}"
            class="form-control tabular @error('nomor_telepon') is-invalid @enderror"
            inputmode="numeric"
            pattern="[0-9]+"
            minlength="9"
            maxlength="20"
            placeholder="Contoh: 081234567890"
            title="Nomor telepon harus berupa angka saja (9-20 digit)"
            required
        >
        @error('nomor_telepon')
            <span class="form-error">{{ $message }}</span>
        @else
            <span class="form-hint">Hanya angka, bersifat unik (tidak boleh sama dengan siswa lain).</span>
        @enderror
    </div>

    <div class="form-group form-group-full">
        <label for="email" class="form-label">
            Alamat Email <span class="required-mark">*</span>
        </label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $siswa->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            maxlength="150"
            placeholder="Contoh: nama.siswa@siswa.sch.id"
            required
        >
        @error('email')
            <span class="form-error">{{ $message }}</span>
        @else
            <span class="form-hint">Harus format email valid dan bersifat unik.</span>
        @enderror
    </div>

    <div class="form-group form-group-full">
        <label for="alamat" class="form-label">
            Alamat Lengkap <span class="required-mark">*</span>
        </label>
        <textarea
            id="alamat"
            name="alamat"
            class="form-control @error('alamat') is-invalid @enderror"
            maxlength="500"
            placeholder="Masukkan alamat lengkap tempat tinggal siswa"
            required
        >{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
        @error('alamat')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>
