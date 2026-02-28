@php
$navUser = isset($loggeduserinfo) ? $loggeduserinfo : (isset($loginginfo) ? $loginginfo : null);
@endphp
@if($navUser)
<nav class="bg-white border-b border-gray-200 shadow-sm mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-3 py-3 text-sm font-medium">
            <a href="{{ route('user_dashboard') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">Profile</a>
            <a href="{{ route('admin_list') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">Admin List</a>
            <a href="{{ route('br_list') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">BR List</a>
            <a href="{{ route('batchmates') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">My Batchmates</a>
            <a href="{{ route('member_list') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">All Members</a>
            <a href="{{ route('registration_copy') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">Member Card</a>
            @if($navUser->br_status != NULL)
            <a href="{{ route('br_panel') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">BR Dashboard</a>
            @endif
            @if($navUser->br_status == 2)
            <a href="{{ route('manage_member_view') }}" class="text-gray-700 hover:text-indigo-600 transition-colors">Admin Dashboard</a>
            @endif
            <a href="{{ route('sghs_donation') }}" class="ml-auto px-3 py-1.5 bg-green-600 text-white rounded-md text-xs font-semibold hover:bg-green-700 transition-colors">EX-SGHS CSR</a>
        </div>
    </div>
</nav>
@endif
