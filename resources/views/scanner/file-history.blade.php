@extends('layouts.threatlens')

@section('title', 'File Scan History | ThreatLens')
@section('breadcrumb', 'File Scanner / History')
@section('page-heading', 'File Scan History')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/file-history.css') }}">
@endsection

@section('content')

<div class="fh-page">

    <div class="fh-header">
        <div>
            <span class="fh-eyebrow">FILE SECURITY / SCAN RECORDS</span>
            <h1>File Scan History</h1>
            <p>View your previous file security analysis results.</p>
        </div>

        <a href="{{ route('file-scanner.index') }}" class="fh-button">
            + Scan New File
        </a>
    </div>

    <div class="fh-card">

        <div class="fh-card-header">
            <div>
                <h3>Analysis Records</h3>
                <p>History of files analyzed through VirusTotal</p>
            </div>

            <span class="fh-total">
                {{ $scans->total() }} Records
            </span>
        </div>

        <div class="fh-table-wrapper">
            <table class="fh-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>File Name</th>
                        <th>File Size</th>
                        <th>Malicious</th>
                        <th>Risk Level</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($scans as $index => $scan)
                        <tr>
                            <td>{{ $scans->firstItem() + $index }}</td>

                            <td>
                                <span class="fh-file-name">
                                    {{ $scan->file_name }}
                                </span>
                            </td>

                            <td>
                                {{ number_format($scan->file_size / 1024, 2) }} KB
                            </td>

                            <td>
                                <strong>{{ $scan->malicious }}</strong>
                            </td>

                            <td>
                                @if ($scan->risk_level)
                                    <span class="fh-risk {{ strtolower($scan->risk_level) }}">
                                        {{ strtoupper($scan->risk_level) }}
                                    </span>
                                @else
                                    <span class="fh-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="fh-status {{ strtolower($scan->status) }}">
                                    {{ strtoupper($scan->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $scan->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <a href="{{ route('file-scanner.detail', $scan->id) }}"
                                   class="fh-detail-link">
                                    View Detail →
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="fh-empty">
                                <strong>No File Scan History</strong>
                                <p>Your previous file scans will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($scans->hasPages())
            <div class="fh-pagination">
                {{ $scans->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
