@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="mb-4 fw-bold text-center">🚀 Submit Your Product</h3>

                    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Product Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Product Name</label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="Enter product name" required>
                        </div>

                        <!-- Description with Summernote -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea id="summernote" name="description"></textarea>
                        </div>

                        <!-- Thumbnail -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Thumbnail Image</label>
                            <input type="file" name="thumbnail" class="form-control rounded-3 mb-2">
                            <input type="url" name="thumbnail_url" class="form-control rounded-3" placeholder="Or paste image URL">
                        </div>

                        <!-- Working Video -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Working Video (YouTube Link)</label>
                            <input type="url" name="video_link" class="form-control rounded-3" placeholder="https://youtube.com/...">
                        </div>

                        <!-- Official Links -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Official Links</label>
                            <div id="links-wrapper">
                                <div class="d-flex mb-2">
                                    <input type="text" name="links[0][label]" class="form-control rounded-start" placeholder="Website">
                                    <input type="url" name="links[0][url]" class="form-control rounded-end" placeholder="https://example.com">
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addLink()">+ Add More</button>
                        </div>

                        <!-- Tags -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tags</label>
                            <input type="text" name="tags" class="form-control rounded-3" placeholder="e.g. SaaS, AI, Productivity">
                            <small class="text-muted">Separate tags with commas</small>
                        </div>

                        <!-- Submit -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success rounded-3 fw-semibold">Submit Product 🚀</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Summernote -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            placeholder: 'Write something amazing about your product...',
            tabsize: 2,
            height: 200,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });

    // Add dynamic links
    let linkIndex = 1;
    function addLink() {
        let html = `
            <div class="d-flex mb-2">
                <input type="text" name="links[${linkIndex}][label]" class="form-control rounded-start" placeholder="Label">
                <input type="url" name="links[${linkIndex}][url]" class="form-control rounded-end" placeholder="https://example.com">
            </div>`;
        $('#links-wrapper').append(html);
        linkIndex++;
    }
</script>
@endsection
