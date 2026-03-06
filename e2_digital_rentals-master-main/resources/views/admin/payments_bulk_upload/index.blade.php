@extends('layouts.main')

@section('content')
    <div class="nk-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between">
                            <div class="nk-block-head-content">
                                <h3 class="nk-block-title page-title">Payments Bulk Upload</h3>
                            </div>
                            <div class="nk-block">
                                <a href="{{ route('admin.payments-bulk-upload.template') }}" class="btn btn-primary">
                                    Download Sample Excel Template
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('admin.payments-bulk-upload.preview') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label>Select Excel File (.xlsx or .csv)</label>
                                    <input type="file" name="upload_file" class="form-control" required>
                                </div>

                                <button class="btn btn-primary mt-3">Preview Data</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Upload History --}}
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Previous Bulk Uploads</h5>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Total Records</th>
                            <th>Uploaded By</th>
                            <th>Uploaded At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($uploads as $upload)
                            <tr>
                                <td>{{ $upload->original_filename }}</td>
                                <td>{{ $upload->payments_count }}</td>
                                <td>{{ $upload->user?->name ?? 'N/A' }}</td>
                                <td>{{ $upload->created_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                <td>
                                    @if($upload->status === 'pending')
                                        <span class="badge bg-secondary">Pending</span>
                                    @elseif($upload->status === 'partially_completed')
                                        <span class="badge bg-warning">Partially Completed</span>
                                    @elseif($upload->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($upload->status) }}</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle btn btn-icon btn-trigger"
                                            id="dropdownMenuButton{{ $upload->id }}" data-bs-toggle="dropdown"><em
                                                class="icon ni ni-more-h"></em></a>

                                        <div class="dropdown-menu dropdown-menu-end">
                                            <ul class="link-list-opt no-bdr"
                                                aria-labelledby="dropdownMenuButton{{ $upload->id }}">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.payments-bulk-upload.show', $upload->id) }}">
                                                        <em class="icon ni ni-eye"></em>
                                                        <span>{{ __('View Payments')}}</span>
                                                    </a>
                                                </li>
                                                @if($upload->status === 'pending')
                                                    <li>
                                                        <form
                                                            action="{{ route('admin.payments-bulk-upload.destroy', $upload->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this upload and all its payments? This action cannot be undone.');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <em class="icon ni ni-trash text-danger"></em>
                                                                <span class="text-danger">{{ __('Delete Upload')}}</span>
                                                            </button>

                                                        </form>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No uploads found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $uploads->links() }}
                </div>
            </div>
        </div>


    </div>
@endsection