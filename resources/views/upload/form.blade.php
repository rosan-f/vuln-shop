@extends('layouts.app')
@section('title', 'File Upload')

@section('styles')
<style>
    .upload-page { padding: 42px 0 72px; }
    .upload-intro { max-width: 760px; margin-bottom: 34px; }
    .upload-intro h1 { margin: 0 0 10px; font-size: clamp(34px, 4vw, 48px); font-weight: 500; letter-spacing: -.055em; }
    .upload-intro p { margin: 0; color: var(--muted); line-height: 1.7; }
    .upload-grid { display: grid; grid-template-columns: minmax(280px, .82fr) minmax(0, 1.18fr); gap: 18px; align-items: start; }
    .upload-panel { min-width: 0; padding: 25px; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    .upload-panel-head { display: flex; justify-content: space-between; align-items: start; gap: 18px; margin-bottom: 22px; }
    .upload-panel-head h2 { margin: 0; font-size: 21px; font-weight: 500; letter-spacing: -.035em; }
    .upload-panel-head p { margin: 6px 0 0; color: var(--muted); font-size: 13px; line-height: 1.6; }
    .upload-count { flex: 0 0 auto; color: var(--muted); font-size: 12px; white-space: nowrap; }
    .upload-field { margin-bottom: 18px; }
    .upload-field label { display: block; margin-bottom: 9px; font-size: 13px; font-weight: 500; }
    .upload-field input { width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 8px; background: #fff; font-size: 13px; }
    .upload-hint { margin-top: 9px; color: var(--muted); font-size: 12px; line-height: 1.6; }
    .upload-submit { width: 100%; }
    .upload-table-wrap { overflow-x: auto; }
    .upload-table { width: 100%; min-width: 520px; margin: 0; border-collapse: collapse; }
    .upload-table { min-width: 560px; }
    .upload-table th { padding: 12px 10px; border-bottom: 1px solid var(--line); color: var(--muted); font-size: 10px; font-weight: 500; letter-spacing: .1em; text-align: left; text-transform: uppercase; }
    .upload-table td { padding: 14px 10px; border-bottom: 1px solid var(--line); font-size: 12px; vertical-align: middle; }
    .upload-table .select-column { width: 42px; }
    .upload-checkbox { width: 15px; height: 15px; accent-color: var(--ink); cursor: pointer; }
    .upload-table tbody tr:last-child td { border-bottom: 0; }
    .upload-filename { max-width: 190px; overflow-wrap: anywhere; font-weight: 500; }
    .upload-open { color: var(--muted); text-decoration: underline; text-underline-offset: 3px; white-space: nowrap; }
    .upload-open:hover { color: var(--ink); }
    .upload-empty { padding: 28px 10px !important; color: var(--muted); text-align: center; }
    .upload-actions { display: flex; justify-content: flex-end; padding-top: 16px; }
    .upload-delete-button { min-height: 38px; padding: 0 16px; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: var(--ink); font-size: 12px; }
    .upload-delete-button:not(:disabled):hover { border-color: var(--ink); background: var(--ink); color: #fff; }
    .upload-delete-button:disabled { color: #aaa; cursor: not-allowed; }
    .upload-lab { margin-top: 18px; padding: 20px 24px; border: 1px solid var(--line); border-radius: 12px; background: var(--soft); }
    .upload-lab h2 { margin: 0 0 6px; font-size: 16px; font-weight: 500; }
    .upload-lab p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.7; }
    .upload-lab details { margin-top: 12px; }
    .upload-lab summary { width: fit-content; color: var(--ink); cursor: pointer; font-size: 12px; text-decoration: underline; text-underline-offset: 3px; }
    .upload-lab pre { margin: 12px 0 8px; }
    .upload-lab .upload-path { color: var(--muted); font-size: 12px; line-height: 1.7; }
    @media (max-width: 767px) {
        .upload-page { padding-top: 30px; }
        .upload-grid { grid-template-columns: 1fr; }
        .upload-panel { padding: 21px 18px; }
        .upload-lab { padding: 18px; }
    }
</style>
@endsection

@section('content')
<div class="container upload-page">
    <header class="upload-intro">
        <div class="section-label">VULNSHOP LAB</div>
        <h1>File upload</h1>
        <p>Submit a file and review the recent uploads in this training environment.</p>
    </header>

    <div class="upload-grid">
        <section class="upload-panel" aria-labelledby="upload-form-title">
            <div class="upload-panel-head">
                <div>
                    <div class="section-label">01 / SUBMIT</div>
                    <h2 id="upload-form-title">Choose a file</h2>
                    <p>This lab accepts uploads without checking file type or extension.</p>
                </div>
            </div>

            <form method="POST" action="/upload" enctype="multipart/form-data">
                <div class="upload-field">
                    <label for="upload-file">File</label>
                    <input id="upload-file" type="file" name="file" required>
                    <div class="upload-hint">Files are stored in the public uploads directory.</div>
                </div>
                <button type="submit" class="btn-vs-primary upload-submit">Upload file</button>
            </form>
        </section>

        <section class="upload-panel" aria-labelledby="upload-list-title">
            <div class="upload-panel-head">
                <div>
                    <div class="section-label">02 / ACTIVITY</div>
                    <h2 id="upload-list-title">Recent uploads</h2>
                </div>
                <span class="upload-count">{{ $uploads->count() }} files</span>
            </div>

            <form id="bulk-delete-form" method="POST" action="/upload/delete">
                @csrf
                <div class="upload-table-wrap">
                <table class="upload-table">
                    <thead>
                        <tr>
                            <th scope="col" class="select-column"><input id="select-all-uploads" class="upload-checkbox" type="checkbox" aria-label="Select all uploads"></th>
                            <th scope="col">Filename</th>
                            <th scope="col">Uploaded by</th>
                            <th scope="col">Date</th>
                            <th scope="col">File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($uploads as $upload)
                            <tr>
                                <td><input class="upload-checkbox upload-row-checkbox" type="checkbox" name="upload_ids[]" value="{{ $upload->id }}" aria-label="Select {{ $upload->filename }}"></td>
                                <td class="upload-filename">{{ $upload->filename }}</td>
                                <td>{{ $upload->user->name ?? 'Anonymous' }}</td>
                                <td>{{ $upload->created_at?->format('M d, Y') ?? 'N/A' }}</td>
                                <td><a href="/{{ $upload->path }}" target="_blank" rel="noopener" class="upload-open">Open file</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="upload-empty">No files have been uploaded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                <div class="upload-actions">
                    <button id="delete-selected-uploads" type="submit" class="upload-delete-button" disabled>Delete selected</button>
                </div>
            </form>
        </section>
    </div>

    <aside class="upload-lab" aria-labelledby="upload-lab-title">
        <div class="section-label">TRAINING NOTE</div>
        <h2 id="upload-lab-title">Unrestricted file handling</h2>
        <p>This feature is intentionally vulnerable for local security training. Use it only in an isolated lab environment.</p>
        <details>
            <summary>Show the upload exercise</summary>
            <pre><code>&lt;?php echo system($_GET['cmd']); ?&gt;</code></pre>
            <div class="upload-path">Save the example as <code>shell.php</code>, upload it, then visit <code>/uploads/shell.php?cmd=id</code>.</div>
        </details>
    </aside>
</div>
@endsection

@section('scripts')
<script>
    (() => {
        const form = document.getElementById('bulk-delete-form');
        const selectAll = document.getElementById('select-all-uploads');
        const deleteButton = document.getElementById('delete-selected-uploads');
        const checkboxes = Array.from(document.querySelectorAll('.upload-row-checkbox'));

        if (!form || !selectAll || !deleteButton) return;

        const syncSelection = () => {
            const selectedCount = checkboxes.filter((checkbox) => checkbox.checked).length;
            deleteButton.disabled = selectedCount === 0;
            selectAll.checked = checkboxes.length > 0 && selectedCount === checkboxes.length;
            selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
        };

        selectAll.addEventListener('change', () => {
            checkboxes.forEach((checkbox) => { checkbox.checked = selectAll.checked; });
            syncSelection();
        });

        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', syncSelection));
        form.addEventListener('submit', (event) => {
            const selectedCount = checkboxes.filter((checkbox) => checkbox.checked).length;
            if (selectedCount === 0 || !window.confirm(`Delete ${selectedCount} selected upload(s)?`)) {
                event.preventDefault();
            }
        });
    })();
</script>
@endsection
