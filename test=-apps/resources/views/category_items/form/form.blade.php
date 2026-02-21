<form method="POST" enctype="multipart/form-data">
    @csrf
        <div class="form-group">
            <label>Kode Kategori</label>
            <input type="text" class="form-control" name="kode" required>
        </div>
    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required">
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
