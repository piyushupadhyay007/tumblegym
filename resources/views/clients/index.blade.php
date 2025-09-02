@extends('layouts.app')
@section('title',  'Members')
@section('content')

<!-- Members Page Header -->
            <div class="page-header">
                <h4>@yield('title')</h4>
                <a href="{{ route('members.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Member
                </a>
            </div>

            <!-- Metric Cards -->
            <div class="metric-cards-container">
                <div class="metric-card">
                    <div class="title">Total Members</div>
                    <div class="value">{{ number_format($stats['active_members']) }}</div>
                    <div class="change positive"><i class="fas fa-caret-up"></i> {{ $stats['active_members_change'] }} last month</div>
                </div>
                <div class="metric-card">
                    <div class="title">Active Members</div>
                    <div class="value">{{ $stats['expiring_memberships'] }}</div>
                    <div class="change positive"><i class="fas fa-caret-up"></i> {{ $stats['expiring_memberships_change'] }} from last month</div>
                </div>
                <div class="metric-card">
                    <div class="title">Memberships Expiring</div>
                    <div class="value">{{ $stats['expiring_memberships'] }}</div>
                    <div class="change neutral"><i class="fas fa-minus"></i> {{ $stats['expiring_memberships_change'] }} from last month</div>
                </div>
                <div class="metric-card">
                    <div class="title">New Members This Month</div>
                    <div class="value">{{ $stats['new_members_this_month'] }}</div>
                    <div class="change positive"><i class="fas fa-caret-up"></i> {{ $stats['new_members_change'] }} from last month</div>
                </div>
            </div>

            <!-- Members Table Section -->
            <div class="members-table-card">
                <div class="table-header">
                    <h5>All Members</h5>
                    <div class="table-actions">
                          <form method="GET" action="{{ route('members.index') }}" class="flex flex-wrap gap-4 items-end">
                        <div class="search-box">
                            <input type="text" placeholder="Search members...">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                        <button class="filter-btn"><i class="fas fa-filter"></i> Filter</button>
</form>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="members-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Membership Type</th>
                                <th>Last Activity</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             @forelse($members as $member)
                            <tr>
                                <td data-label="Name" class="member-name-cell">
                                    <div class="member-info">
                                          @if($member->profile_image)
                                          <img src="{{ Storage::url($member->profile_image) }}"
                                            onerror="this.src='https://placehold.co/40x40/161b22/e6edf3?text=Error'"
                                            alt="Profile Picture">
                                              @endif
                                          
                                        <div>
                                            <div class="member-name">{{ substr($member->name, 0, 1) }}</div>
                                            <div class="member-email">{{ $member->email }}</div>
                                             @if($member->phone)
                                            <div class="text-sm text-gray-400">{{ $member->phone }}</div>
                                        @endif
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Membership Type">  {{ $member->membership_type }}</td>
                                <td data-label="Last Activity"> {{ $member->last_activity ? $member->last_activity->diffForHumans() : 'Never' }}</td>
                                <td data-label="Status"><span class="status-badge active">{{ $member->status }}</span></td>
                                <td data-label="Action"><a href="{{ route('members.show', $member) }}" class="action-btn">View</a></td>
                            </tr>
                             @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <p class="text-lg font-medium">No members found</p>
                                <p class="text-sm">Get started by adding your first member.</p>
                                <a href="{{ route('members.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-medium">
                                    Add Member
                                </a>
                            </td>
                        </tr>
                        @endforelse
                          
                        </tbody>
                    </table>
                </div>

                  <!-- Pagination -->
            @if($members->hasPages())
            <div class="bg-gray-800 px-6 py-4 border-t border-gray-700">
                {{ $members->links() }}
            </div>
            @endif
                <!-- Pagination -->
                <div class="pagination-container">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-custom">
                            <li class="page-item"><a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">...</a></li>
                            <li class="page-item"><a class="page-link" href="#">9</a></li>
                            <li class="page-item"><a class="page-link" href="#">10</a></li>
                            <li class="page-item"><a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
 
@endsection