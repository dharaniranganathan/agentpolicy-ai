@extends('layouts.app')
@section('title', 'Master data')
@section('content')
<div class="head">
    <div><h1>Master data centre</h1><p class="muted">Keep insurer, product and commission reference data current across your agency.</p></div>
    <span class="badge">Agency-wide live catalogue</span>
</div>
<div class="stats">
    <div class="card stat"><span class="muted">Insurance companies</span><strong>{{ number_format($insurerCount) }}</strong><a href="{{ route('insurers.index') }}">Manage insurers →</a></div>
    <div class="card stat"><span class="muted">Insurance products</span><strong>{{ number_format($productCount) }}</strong><a href="{{ route('products.index') }}">Manage products →</a></div>
    <div class="card stat"><span class="muted">Commission rules</span><strong>↗</strong><a href="{{ route('commissions.index') }}">Manage commission rates →</a></div>
</div>
<div class="grid2">
    <section class="card">
        <h2>Import / sync from CSV</h2>
        <p class="muted">Import a trusted insurer or product CSV. Matching records are updated; new records are added. Product rows must reference an insurer already in your catalogue.</p>
        <form method="post" action="{{ route('master-data.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="field"><label>Data type</label><select name="data_type" required><option value="insurers">Insurance companies</option><option value="products">Insurance products</option></select></div>
            <div class="field"><label>Source name</label><input name="source_name" maxlength="150" required placeholder="e.g. IRDAI published directory / insurer catalogue"></div>
            <div class="field"><label>CSV file (maximum 5 MB)</label><input type="file" name="file" accept=".csv,.txt" required></div>
            <button class="btn" type="submit">Import master data</button>
        </form>
        <hr>
        <h3>CSV templates / export</h3>
        <div class="actions"><a class="btn small secondary" href="{{ route('master-data.export','insurers') }}">Download insurer CSV</a><a class="btn small secondary" href="{{ route('master-data.export','products') }}">Download product CSV</a></div>
    </section>
    <section class="card">
        <h2>External data sources</h2>
        <p>Use official IRDAI publications and insurer-issued product catalogues as your source files. Upload the latest published CSV here to sync it into your agency catalogue.</p>
        <p class="muted">There is no verified public IRDAI real-time API configured in this release. The app will not scrape websites or invent product terms. API-based sync can be connected when an official feed and access terms are confirmed.</p>
        <p><strong>Data safety:</strong> each import is limited to your agency. A source label and row counts are saved in the sync history.</p>
    </section>
</div>
<div class="card">
    <h2>Recent import history</h2>
    <div class="tablewrap"><table><thead><tr><th>Date</th><th>Type</th><th>Source</th><th>Status</th><th>Seen</th><th>Added</th><th>Updated</th><th>Skipped</th><th>By</th></tr></thead><tbody>
    @forelse($recentRuns as $run)
        <tr><td>{{ $run->created_at->format('d M Y H:i') }}</td><td>{{ ucfirst($run->data_type) }}</td><td>{{ $run->source_name }}</td><td><span class="badge">{{ ucfirst($run->status) }}</span></td><td>{{ $run->rows_seen }}</td><td>{{ $run->rows_created }}</td><td>{{ $run->rows_updated }}</td><td>{{ $run->rows_skipped }}</td><td>{{ $run->user?->name ?? '—' }}</td></tr>
    @empty
        <tr><td colspan="9" class="muted">No imports yet.</td></tr>
    @endforelse
    </tbody></table></div>
</div>
@endsection
