<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .image-container { position: relative; display: inline-block; margin: 10px; }
        .image-container .delete-check { position: absolute; top: 5px; right: 5px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Edit Product: {{ $product->name }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <hr>

        <h5>Current Images</h5>
        <div class="mb-3">
            @if($product->images->count() > 0)
                @foreach($product->images as $image)
                    <div class="image-container">
                        <img src="{{ $image->url }}" alt="Product Image" width="150" class="img-thumbnail">
                        <div class="form-check delete-check">
                            <input class="form-check-input" type="checkbox" name="deleted_images[]" value="{{ $image->id }}" id="delete_image_{{ $image->id }}">
                            <label class="form-check-label" for="delete_image_{{ $image->id }}">Delete</label>
                        </div>
                    </div>
                @endforeach
            @else
                <p>No images found for this product.</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="images" class="form-label">Upload New Images</label>
            <input class="form-control" type="file" id="images" name="images[]" multiple>
            <div class="form-text">Select new images to add them to the product.</div>
        </div>

        <button type="submit" class="btn btn-success">Update Product</button>
    </form>
</div>
</body>
</html>