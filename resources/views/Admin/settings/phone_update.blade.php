@extends('Admin.master')
@section('title', 'Update Member Phone')

@section('content')
<div class="max-w-4xl mx-auto" x-data="phoneUpdateApp()">
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="page-title">Update Member Phone Number</h1>
        <p class="page-subtitle">Search a member and update their phone number. The change will be reflected across all related records.</p>
    </div>

    {{-- Search Section --}}
    <div class="card mb-6">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/25">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Search Member</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Search by phone number or name</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="flex gap-4">
                <div class="flex-1">
                    <input type="text" x-model="searchQuery" @keyup.enter="searchMember()" 
                           class="form-input" placeholder="Enter phone number or name...">
                </div>
                <button type="button" @click="searchMember()" :disabled="loading"
                        class="btn-primary px-6 flex items-center gap-2">
                    <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Search
                </button>
            </div>
        </div>
    </div>

    {{-- Search Results --}}
    <template x-if="members.length > 0">
        <div class="card mb-6">
            <div class="card-header">
                <h3 class="font-semibold text-gray-900">Search Results</h3>
            </div>
            <div class="card-body p-0">
                <div class="divide-y divide-gray-100">
                    <template x-for="member in members" :key="member.id">
                        <div class="p-4 hover:bg-gray-50 cursor-pointer transition-colors" 
                             @click="selectMember(member)"
                             :class="{'bg-indigo-50 border-l-4 border-indigo-500': selectedMember && selectedMember.id === member.id}">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-gray-200 overflow-hidden flex-shrink-0">
                                    <template x-if="member.FilePath">
                                        <img :src="'{{ asset('Uploads') }}/' + member.FilePath" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!member.FilePath">
                                        <div class="w-full h-full flex items-center justify-center bg-indigo-100">
                                            <span class="text-indigo-600 font-bold text-lg" x-text="member.FullName?.charAt(0)"></span>
                                        </div>
                                    </template>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900" x-text="member.FullName"></p>
                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                            <span x-text="member.PhoneNumber"></span>
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            Batch: <span x-text="member.Batch"></span>
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold">Select</span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>

    {{-- Update Form --}}
    <template x-if="selectedMember">
        <div class="card">
            <div class="card-header bg-gradient-to-r from-green-500 to-emerald-600">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-base">Update Phone Number</h3>
                        <p class="text-xs text-white/80 mt-0.5" x-text="'Member: ' + selectedMember.FullName"></p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Current Phone Number</label>
                        <input type="text" class="form-input bg-gray-100" :value="selectedMember.PhoneNumber" readonly>
                        <p class="text-xs text-gray-500 mt-1">This is the member's current phone number (User ID)</p>
                    </div>
                    <div>
                        <label class="form-label">New Phone Number <span class="text-red-500">*</span></label>
                        <input type="text" x-model="newPhone" class="form-input" placeholder="e.g. 01712345678">
                        <p class="text-xs text-gray-500 mt-1">Enter the new phone number</p>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <div>
                            <p class="font-semibold text-amber-800">Important Notice</p>
                            <ul class="text-sm text-amber-700 mt-1 space-y-1">
                                <li>• Phone number will be updated in all related records (Donations, ID Cards)</li>
                                <li>• Member will receive SMS notification about the change</li>
                                <li>• Member will need to use new number to login</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <input type="checkbox" x-model="sendSms" id="sendSmsNotification" class="w-5 h-5 rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <label for="sendSmsNotification" class="text-sm text-gray-700">Send SMS notification to new phone number</label>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="selectedMember = null; newPhone = ''" class="btn-secondary">
                        Cancel
                    </button>
                    <button type="button" @click="updatePhone()" :disabled="updating || !newPhone"
                            class="btn-primary px-6 flex items-center gap-2">
                        <svg x-show="!updating" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <svg x-show="updating" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span x-text="updating ? 'Updating...' : 'Update Phone'"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- Success/Error Alert --}}
    <template x-if="alertMessage">
        <div class="fixed bottom-6 right-6 z-50 animate-slide-up">
            <div :class="alertType === 'success' ? 'bg-green-500' : 'bg-red-500'" 
                 class="text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
                <svg x-show="alertType === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <svg x-show="alertType === 'error'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span x-text="alertMessage"></span>
                <button @click="alertMessage = null" class="ml-2 hover:bg-white/20 rounded-full p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </template>
</div>
@endsection

@push('footer')
<script>
function phoneUpdateApp() {
    return {
        searchQuery: '',
        members: [],
        selectedMember: null,
        newPhone: '',
        sendSms: true,
        loading: false,
        updating: false,
        alertMessage: null,
        alertType: 'success',

        async searchMember() {
            if (!this.searchQuery.trim()) return;
            
            this.loading = true;
            this.members = [];
            
            try {
                const response = await fetch('{{ route("admin.phone_update.search") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ search: this.searchQuery })
                });
                
                const data = await response.json();
                this.members = data.members || [];
                
                if (this.members.length === 0) {
                    this.showAlert('No members found', 'error');
                }
            } catch (error) {
                this.showAlert('Search failed: ' + error.message, 'error');
            } finally {
                this.loading = false;
            }
        },

        selectMember(member) {
            this.selectedMember = member;
            this.newPhone = '';
        },

        async updatePhone() {
            if (!this.selectedMember || !this.newPhone) return;
            
            this.updating = true;
            
            try {
                const response = await fetch('{{ route("admin.phone_update.save") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        member_id: this.selectedMember.id,
                        new_phone: this.newPhone,
                        send_sms: this.sendSms
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.showAlert(data.message, 'success');
                    // Update the member in the list
                    this.selectedMember.PhoneNumber = this.newPhone;
                    const memberIndex = this.members.findIndex(m => m.id === this.selectedMember.id);
                    if (memberIndex !== -1) {
                        this.members[memberIndex].PhoneNumber = this.newPhone;
                    }
                    this.newPhone = '';
                } else {
                    this.showAlert(data.message, 'error');
                }
            } catch (error) {
                this.showAlert('Update failed: ' + error.message, 'error');
            } finally {
                this.updating = false;
            }
        },

        showAlert(message, type) {
            this.alertMessage = message;
            this.alertType = type;
            setTimeout(() => {
                this.alertMessage = null;
            }, 5000);
        }
    };
}
</script>
@endpush
