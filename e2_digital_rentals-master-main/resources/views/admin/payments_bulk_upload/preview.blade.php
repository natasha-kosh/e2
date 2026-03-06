@extends('layouts.main')

@section('content')
    <div class="nk-content">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <h4 class="mb-3">Preview Uploaded Data</h4>

                    {{-- Summary --}}
                    <div class="alert alert-info">
                        <strong>Total Rows:</strong> {{ count($rows) }} |
                        <strong>Valid:</strong> {{ count($validRows) }} |
                        <strong>Invalid:</strong> {{ count($invalidRows) }}
                    </div>

                    <div class="card">
                        <div class="card-body table-responsive">

                            {{-- Preview Table --}}
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        @foreach($header as $column)
                                            <th>{{ $column }}</th>
                                        @endforeach
                                        <th>Errors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($validRows as $row)
                                        <tr class="table-success">
                                            @foreach($row as $col)
                                                <td>{{ $col }}</td>
                                            @endforeach
                                            <td>—</td>
                                        </tr>
                                    @endforeach

                                    @foreach($invalidRows as $bad)
                                        <tr class="table-danger">
                                            @foreach($bad['row'] as $col)
                                                <td>{{ $col }}</td>
                                            @endforeach
                                            <td>
                                                <ul class="mb-0">
                                                    @foreach($bad['errors'] as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{-- Save + Cancel Buttons --}}
                            <div class="mt-4 mb-3 d-flex gap-3">
                                <div class="nk-block">
                                    <a href="{{ route('admin.payments-bulk-upload.index') }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                                @if(count($invalidRows) === 0)
                                    <form method="POST" action="{{ route('admin.payments-bulk-upload.store') }}">
                                        @csrf
                                        <input type="hidden" name="valid_rows" value="{{ json_encode($validRows) }}">
                                        <input type="hidden" name="file_name" value="{{ $fileName }}">
                                        <button type="submit" class="btn btn-success">
                                            Save Payments
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="btn btn-success">
                                        Fix Errors Before Saving
                                    </button>
                                @endif

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection