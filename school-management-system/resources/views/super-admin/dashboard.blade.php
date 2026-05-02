@extends('layouts.super-admin')
@section('title', 'Hub Dashboard')
@section('breadcrumb')<li class="breadcrumb-item active">Dashboard</li>@endsection
@section('content')

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    @php $hubStats = [
        ['label'=>'Total Schools','value'=>$stats['total_schools'],'icon'=>'buildings','from'=>'#6366f1','to'=>'#8b5cf6'],
        ['label'=>'Active Schools','value'=>$stats['active_schools'],'icon'=>'building-check','from'=>'#059669','to'=>'#10b981'],
        ['label'=>'Total Students','value'=>number_format($stats['total_students']),'icon'=>'person-badge','from'=>'#0369a1','to'=>'#0ea5e9'],
        ['label'=>'Total Revenue','value'=>'UGX '.number_format($stats['total_revenue']),'icon'=>'cash-coin','from'=>'#b45309','to'=>'#f59e0b'],
    ]; @endphp
    @foreach($hubStats as $s)
    <div class="col-sm-6 col-xl-3">
        <div class="hub-stat" style="background:linear-gradient(135deg,{{ $s['from'] }},{{ $s['to'] }});">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div><p class="mb-1 opacity-75 small">{{ $s['label'] }}</p><h3 class="fw-bold mb-0">{{ $s['value'] }}</h3></div>
                <i class="bi bi-{{ $s['icon'] }}" style="font-size:2.5rem;opacity:.25;"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Schools Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-buildings me-2"></i>All Schools</span>
        <a href="{{ route('super-admin.schools.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Add School</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead class="bg-light"><tr><th>School Name</th><th>Contact</th><th>Students</th><th>Staff</th><th>Users</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($schools as $school)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $school->logo_url }}" class="rounded" width="36" height="36" alt="">
                            <div>
                                <div class="fw-semibold">{{ $school->name }}</div>
                                <small class="text-muted">{{ $school->motto }}</small>
                            </div>
                        </div>
                    </td>
                    <td><small>{{ $school->email }}<br>{{ $school->phone }}</small></td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ $school->students_count }}</span></td>
                    <td><span class="badge bg-info-subtle text-info">{{ $school->staff_count }}</span></td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $school->users_count }}</span></td>
                    <td>
                        @if($school->status === 'active')<span class="badge bg-success-subtle text-success">Active</span>
                        @elseif($school->status === 'suspended')<span class="badge bg-danger-subtle text-danger">Suspended</span>
                        @else<span class="badge bg-secondary-subtle text-secondary">Inactive</span>@endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('super-admin.schools.show', $school) }}" class="btn btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('super-admin.schools.edit', $school) }}" class="btn btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('super-admin.schools.toggle-status', $school) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-outline-{{ $school->status === 'active' ? 'warning' : 'success' }}" title="{{ $school->status === 'active' ? 'Suspend' : 'Activate' }}">
                                    <i class="bi bi-{{ $school->status === 'active' ? 'pause' : 'play' }}-circle"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">
                    <i class="bi bi-buildings" style="font-size:3rem;opacity:.3;"></i>
                    <p class="mt-2">No schools yet. <a href="{{ route('super-admin.schools.create') }}">Add your first school</a>.</p>
                </td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection
