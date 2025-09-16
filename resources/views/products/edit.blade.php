<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background: lightgray">
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card-border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{ route('products.update', $product->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Upload Gambar</label>
                                <input type="file" name="image" id="" class="form-control @error('image') is-invalid @enderror">
                                <!-- tampilkan pesan error -->
                                 @error('image')
                                 <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                 </div>
                                 @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Deskripsi Product</label>
                                <textarea name="description" id="" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="masukkan deskripsi">{{ old('description', $product->description) }}</textarea>
                                 <!-- tampilkan pesan error -->
                                 @error('description')
                                 <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                 </div>
                                 @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Judul</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $product->title) }}" id="">
                                 <!-- tampilkan pesan error -->
                                 @error('title')
                                 <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                 </div>
                                 @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Harga</label>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $product->price) }}" id="">
                                 <!-- tampilkan pesan error -->
                                 @error('price')
                                 <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                 </div>
                                 @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Stok</label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror" name="stock" value="{{ old('stock', $product->stock) }}" id="">
                                 <!-- tampilkan pesan error -->
                                 @error('stock')
                                 <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                 </div>
                                 @enderror
                            </div>

                            <button type="submit" class="btn btn-md btn-primary me-3">Ubah</button>
                            <button type="reset" class="btn btn-md btn-primary me-3" onclick="window.location.href='{{ route('products.index') }}'">Batal</button>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description');
    </script>
</body>
</html>