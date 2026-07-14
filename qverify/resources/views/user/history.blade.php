@extends('layouts.app')

@section('content')
<div class="glass p-4">
    <h2 class="mb-3">Analysis history</h2>
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Result</th>
                    <th>Confidence</th>
                    <th>Content</th>
                </tr>
            </thead>
            <tbody>
                @foreach($history as $item)
                    <tr>
                        <td>{{ $item->created_at->format('M d, Y') }}</td>
                        <td>{{ $item->input_type }}</td>
                        <td>{{ $item->result }}</td>
                        <td>{{ $item->confidence_score }}%</td>
                        <td>{{ Str::limit($item->content, 80) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $history->links() }}
</div>
@endsection
