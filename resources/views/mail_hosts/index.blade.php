<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-600 flex items-center justify-center font-bold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="8" x="2" y="2" rx="2" ry="2"/>
                        <rect width="20" height="8" x="2" y="14" rx="2" ry="2"/>
                        <line x1="6" x2="6.01" y1="6" y2="6"/>
                        <line x1="6" x2="6.01" y1="18" y2="18"/>
                    </svg>
                </div>
                {{ __('Mail Host Directory') }}
            </h2>
            <a href="{{ route('home') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1.5 transition-colors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Inbox
            </a>
        </div>
    </x-slot>

    <div class="py-12 relative overflow-hidden" x-data="{
        hosts: {{ Js::from(\App\Models\MailHost::getAllHosts()) }},
        search: '',
        filter: 'all',
        page: 1,
        perPage: 15,
        isModalOpen: false,
        isPasteBoxOpen: false,
        pasteText: '',
        newRow: {
            id: '',
            imap_host: '',
            imap_port: 993,
            security: 'ssl',
            smtp_host: '',
            smtp_port: 465
        },
        hostForm: {
            domain_name: '',
            smtp_host: '',
            smtp_security: 'starttls',
            smtp_port: 587,
            incoming_protocol: 'imap',
            imap_host: '',
            imap_security: 'ssl',
            imap_port: 993,
            allow_custom_ports: false
        },
        openModal() {
            this.hostForm = {
                domain_name: '',
                smtp_host: '',
                smtp_security: 'starttls',
                smtp_port: 587,
                incoming_protocol: 'imap',
                imap_host: '',
                imap_security: 'ssl',
                imap_port: 993,
                allow_custom_ports: false
            };
            this.isModalOpen = true;
        },
        onInlineSecurityChange() {
            if (this.newRow.security === 'ssl') {
                this.newRow.imap_port = 993;
                this.newRow.smtp_port = 465;
            } else {
                this.newRow.imap_port = 143;
                this.newRow.smtp_port = 25;
            }
        },
        async saveInlineRow() {
            if (!this.newRow.imap_host && !this.newRow.smtp_host) return;
            try {
                const csrfToken = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content') || '{{ csrf_token() }}';
                const res = await fetch('{{ route('mail-hosts.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        id: this.newRow.id || null,
                        imap_host: this.newRow.imap_host,
                        imap_port: this.newRow.imap_port,
                        security: this.newRow.security,
                        smtp_host: this.newRow.smtp_host,
                        smtp_port: this.newRow.smtp_port
                    })
                });
                const data = await res.json();
                if (data.success) {
                    this.hosts = data.hosts || [...this.hosts, data.host];
                    this.newRow = { id: '', imap_host: '', imap_port: 993, security: 'ssl', smtp_host: '', smtp_port: 465 };
                } else {
                    alert(data.message || 'Error saving host');
                }
            } catch (e) {
                console.error(e);
            }
        },
        async importPastedData() {
            if (!this.pasteText.trim()) return;
            try {
                const csrfToken = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content') || '{{ csrf_token() }}';
                const res = await fetch('{{ route('mail-hosts.bulk') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ raw_data: this.pasteText })
                });
                const data = await res.json();
                if (data.success) {
                    this.hosts = data.hosts;
                    this.pasteText = '';
                    this.isPasteBoxOpen = false;
                } else {
                    alert(data.message || 'Error importing data');
                }
            } catch (e) {
                console.error(e);
            }
        },
        async deleteHost(id) {
            if (!confirm('Are you sure you want to remove host #' + id + '?')) return;
            try {
                const csrfToken = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content') || '{{ csrf_token() }}';
                const res = await fetch('/mail-hosts/' + id, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await res.json();
                if (data.success) {
                    this.hosts = this.hosts.filter(h => h.id !== id);
                }
            } catch (e) {
                console.error(e);
            }
        },
        onSmtpSecurityChange() {
            if (!this.hostForm.allow_custom_ports) {
                if (this.hostForm.smtp_security === 'ssl') this.hostForm.smtp_port = 465;
                else if (this.hostForm.smtp_security === 'starttls') this.hostForm.smtp_port = 587;
                else if (this.hostForm.smtp_security === 'notls') this.hostForm.smtp_port = 25;
            }
        },
        onSmtpPortDropdownChange() {
            if (!this.hostForm.allow_custom_ports) {
                const p = parseInt(this.hostForm.smtp_port);
                if (p === 465) this.hostForm.smtp_security = 'ssl';
                else if (p === 587) this.hostForm.smtp_security = 'starttls';
                else if (p === 25) this.hostForm.smtp_security = 'notls';
            }
        },
        onIncomingSecurityChange() {
            if (!this.hostForm.allow_custom_ports) {
                if (this.hostForm.incoming_protocol === 'imap') {
                    this.hostForm.imap_port = (this.hostForm.imap_security === 'ssl') ? 993 : 143;
                } else {
                    this.hostForm.imap_port = (this.hostForm.imap_security === 'ssl') ? 995 : 110;
                }
            }
        },
        onIncomingProtocolChange() {
            this.onIncomingSecurityChange();
        },
        onIncomingPortDropdownChange() {
            if (!this.hostForm.allow_custom_ports) {
                const p = parseInt(this.hostForm.imap_port);
                if (this.hostForm.incoming_protocol === 'imap') {
                    this.hostForm.imap_security = (p === 993) ? 'ssl' : 'notls';
                } else {
                    this.hostForm.imap_security = (p === 995) ? 'ssl' : 'notls';
                }
            }
        },
        applyPreset(preset) {
            if (preset === 'gmail') {
                this.hostForm.domain_name = 'gmail.com';
                this.hostForm.smtp_host = 'smtp.gmail.com';
                this.hostForm.smtp_security = 'ssl';
                this.hostForm.smtp_port = 465;
                this.hostForm.incoming_protocol = 'imap';
                this.hostForm.imap_host = 'imap.gmail.com';
                this.hostForm.imap_security = 'ssl';
                this.hostForm.imap_port = 993;
            } else if (preset === 'office365') {
                this.hostForm.domain_name = 'outlook.com';
                this.hostForm.smtp_host = 'smtp.office365.com';
                this.hostForm.smtp_security = 'starttls';
                this.hostForm.smtp_port = 587;
                this.hostForm.incoming_protocol = 'imap';
                this.hostForm.imap_host = 'outlook.office365.com';
                this.hostForm.imap_security = 'ssl';
                this.hostForm.imap_port = 993;
            }
        },
        get filtered() {
            let list = this.hosts;
            if (this.filter === 'ssl') list = list.filter(h => (h.imap_encryption || '').toLowerCase() === 'ssl');
            if (this.filter === 'notls') list = list.filter(h => (h.imap_encryption || '').toLowerCase() === 'notls');
            if (this.search) {
                let q = this.search.toLowerCase();
                list = list.filter(h => String(h.id).includes(q) || (h.imap_host || '').toLowerCase().includes(q) || (h.smtp_host || '').toLowerCase().includes(q));
            }
            return list;
        },
        get paginated() {
            let start = (this.page - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        get totalPages() {
            return Math.ceil(this.filtered.length / this.perPage) || 1;
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white rounded-3xl p-8 shadow-xl border border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-2xl font-black text-slate-800 tracking-tight uppercase">Server Configurations</h3>
                        <p class="text-xs text-slate-500 font-semibold mt-0.5">Showing <span class="font-bold text-indigo-600" x-text="filtered.length"></span> mail server profiles.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="text" x-model="search" @input="page = 1" placeholder="Search servers..." class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-semibold w-72">
                        <button @click="isPasteBoxOpen = !isPasteBoxOpen" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                            <span x-text="isPasteBoxOpen ? 'Hide Paste' : 'Bulk Paste TSV'"></span>
                        </button>
                        <button @click="openModal()" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition-all shadow-md flex items-center gap-1.5 whitespace-nowrap">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Add Mail Host</span>
                        </button>
                    </div>
                </div>

                <!-- Bulk Paste Panel -->
                <div x-show="isPasteBoxOpen" x-cloak class="mb-6 p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">Bulk Paste Data (TSV / Excel)</h4>
                            <p class="text-[11px] text-slate-500">Columns: <code class="text-indigo-600 font-mono font-bold">ID &nbsp; IMAP Host &nbsp; Port &nbsp; Security &nbsp; SMTP Host &nbsp; Port</code></p>
                        </div>
                        <button @click="isPasteBoxOpen = false" class="text-slate-400 hover:text-slate-600 text-xs font-bold">Close</button>
                    </div>
                    <textarea x-model="pasteText" rows="5" placeholder="1	mail.mdimembrane.in	993	ssl	mail.mdimembrane.in	465
2	imap.gmail.com	993	notls	smtp.gmail.com	465" class="w-full p-3 font-mono text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 outline-none"></textarea>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] text-slate-400" x-text="pasteText.trim() ? (pasteText.trim().split('\n').length + ' lines detected') : ''"></span>
                        <div class="flex gap-2">
                            <button type="button" @click="pasteText = ''" class="px-3 py-1.5 rounded-lg text-xs font-bold text-slate-500 hover:bg-slate-200">Clear</button>
                            <button type="button" @click="importPastedData()" :disabled="!pasteText.trim()" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-bold shadow-md disabled:opacity-40">Import Rows</button>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="font-black uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                <th class="pb-3 px-3 w-16">ID</th>
                                <th class="pb-3 px-3">IMAP Host</th>
                                <th class="pb-3 px-3 w-24">Port</th>
                                <th class="pb-3 px-3 w-24">Security</th>
                                <th class="pb-3 px-3">SMTP Host</th>
                                <th class="pb-3 px-3 w-24">Port</th>
                                <th class="pb-3 px-3 w-20 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold">
                            <!-- Direct Inline Entry Row -->
                            <tr class="bg-indigo-50/50 border-b border-indigo-100">
                                <td class="py-2.5 px-3">
                                    <input type="number" x-model="newRow.id" placeholder="#" class="w-full px-2 py-1 bg-white border border-slate-200 rounded text-xs font-mono text-center">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="text" x-model="newRow.imap_host" placeholder="IMAP Host" class="w-full px-2.5 py-1 bg-white border border-slate-200 rounded text-xs" @keydown.enter="saveInlineRow()">
                                </td>
                                <td class="py-2.5 px-3">
                                    <select x-model.number="newRow.imap_port" class="w-full px-1.5 py-1 bg-white border border-slate-200 rounded text-xs font-mono">
                                        <option :value="993">993</option>
                                        <option :value="143">143</option>
                                        <option :value="995">995</option>
                                        <option :value="110">110</option>
                                    </select>
                                </td>
                                <td class="py-2.5 px-3">
                                    <select x-model="newRow.security" @change="onInlineSecurityChange()" class="w-full px-1.5 py-1 bg-white border border-slate-200 rounded text-xs uppercase font-bold">
                                        <option value="ssl">ssl</option>
                                        <option value="notls">notls</option>
                                    </select>
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="text" x-model="newRow.smtp_host" placeholder="SMTP Host" class="w-full px-2.5 py-1 bg-white border border-slate-200 rounded text-xs" @keydown.enter="saveInlineRow()">
                                </td>
                                <td class="py-2.5 px-3">
                                    <select x-model.number="newRow.smtp_port" class="w-full px-1.5 py-1 bg-white border border-slate-200 rounded text-xs font-mono">
                                        <option :value="465">465</option>
                                        <option :value="587">587</option>
                                        <option :value="25">25</option>
                                    </select>
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    <button type="button" @click="saveInlineRow()" :disabled="!newRow.imap_host && !newRow.smtp_host" class="px-3 py-1 bg-indigo-600 text-white rounded text-xs font-bold disabled:opacity-40">
                                        Add
                                    </button>
                                </td>
                            </tr>

                            <template x-for="h in paginated" :key="h.id">
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-3 text-slate-400 font-mono" x-text="'#' + h.id"></td>
                                    <td class="py-3 px-3 text-indigo-600 font-bold" x-text="h.imap_host || '-'"></td>
                                    <td class="py-3 px-3 font-mono" x-text="h.imap_port"></td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase"
                                            :class="h.imap_encryption === 'ssl' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600'"
                                            x-text="h.imap_encryption"></span>
                                    </td>
                                    <td class="py-3 px-3 text-blue-600 font-bold" x-text="h.smtp_host || '-'"></td>
                                    <td class="py-3 px-3 font-mono" x-text="h.smtp_port"></td>
                                    <td class="py-3 px-3 text-right">
                                        <button type="button" @click="deleteHost(h.id)" class="text-slate-400 hover:text-red-500 transition-colors p-1" title="Delete Host">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="hosts.length === 0">
                                <td colspan="7" class="py-12 text-center text-slate-400 font-medium">
                                    No mail hosts entered yet. Enter in the top row or use Bulk Paste.
                                </td>
                            </tr>
                            <tr x-show="hosts.length > 0 && filtered.length === 0">
                                <td colspan="7" class="py-12 text-center text-slate-400 font-medium">
                                    No mail hosts matching your search.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div x-show="hosts.length > 0 && filtered.length > 0" class="flex items-center justify-between pt-6 border-t border-slate-100 mt-4 text-xs font-semibold">
                    <span class="text-slate-500" x-text="'Page ' + page + ' of ' + totalPages"></span>
                    <div class="flex gap-2">
                        <button @click="if(page > 1) page--" :disabled="page === 1" class="px-3 py-1 bg-slate-100 rounded-lg">Prev</button>
                        <button @click="if(page < totalPages) page++" :disabled="page >= totalPages" class="px-3 py-1 bg-slate-100 rounded-lg">Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Host Modal -->
        <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div @click.away="isModalOpen = false" class="bg-white rounded-3xl w-full max-w-2xl p-6 sm:p-8 shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <div>
                        <h4 class="text-lg font-black text-slate-800 uppercase">Add Mail Host</h4>
                        <p class="text-xs text-slate-500">Standardized port configuration for mail servers</p>
                    </div>
                    <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('mail-hosts.store') }}" class="space-y-5">
                    @csrf

                    <!-- Presets -->
                    <div class="flex items-center gap-2 p-3 bg-slate-50 rounded-xl text-xs">
                        <span class="font-bold text-slate-400">Presets:</span>
                        <button type="button" @click="applyPreset('gmail')" class="px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700 font-bold hover:border-indigo-500">Gmail</button>
                        <button type="button" @click="applyPreset('office365')" class="px-2.5 py-1 rounded bg-white border border-slate-200 text-slate-700 font-bold hover:border-indigo-500">Office 365</button>
                    </div>

                    <!-- Domain -->
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Domain Name / Label (Optional)</label>
                        <input type="text" name="domain_name" x-model="hostForm.domain_name" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs font-semibold" placeholder="e.g. mdimembrane.in">
                    </div>

                    <!-- SMTP Outgoing Card -->
                    <div class="p-4 bg-indigo-50/40 rounded-2xl border border-indigo-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase text-indigo-900">Outgoing Server (SMTP)</span>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-100 px-2 py-0.5 rounded">Auto-Selected Port</span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">SMTP Host</label>
                            <input type="text" name="smtp_host" x-model="hostForm.smtp_host" required class="w-full px-4 py-2 border border-slate-200 rounded-xl text-xs font-semibold bg-white" placeholder="smtp.gmail.com">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">SMTP Security</label>
                                <select name="smtp_security" x-model="hostForm.smtp_security" @change="onSmtpSecurityChange()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-semibold bg-white">
                                    <option value="starttls">STARTTLS (Standard - 587)</option>
                                    <option value="ssl">SSL / TLS (Secure - 465)</option>
                                    <option value="notls">No TLS / Plain (25)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">
                                    SMTP Port <span class="text-indigo-600" x-show="!hostForm.allow_custom_ports">(Auto)</span>
                                </label>
                                <div x-show="!hostForm.allow_custom_ports">
                                    <select name="smtp_port" :disabled="hostForm.allow_custom_ports" x-model.number="hostForm.smtp_port" @change="onSmtpPortDropdownChange()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-semibold bg-white font-mono">
                                        <option :value="587">587 — STARTTLS</option>
                                        <option :value="465">465 — SSL / TLS</option>
                                        <option :value="25">25 — No TLS</option>
                                    </select>
                                </div>
                                <div x-show="hostForm.allow_custom_ports">
                                    <input type="number" name="smtp_port" :disabled="!hostForm.allow_custom_ports" x-model.number="hostForm.smtp_port" min="1" max="65535" class="w-full px-3 py-2 border border-amber-300 rounded-xl text-xs font-semibold bg-white font-mono" placeholder="Port">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Incoming Card -->
                    <div class="p-4 bg-emerald-50/40 rounded-2xl border border-emerald-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase text-emerald-900">Incoming Server (<span x-text="hostForm.incoming_protocol.toUpperCase()"></span>)</span>
                            <div class="flex gap-1 bg-slate-200 p-0.5 rounded-lg text-[10px] font-bold">
                                <button type="button" @click="hostForm.incoming_protocol = 'imap'; onIncomingProtocolChange()" :class="hostForm.incoming_protocol === 'imap' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600'" class="px-2 py-0.5 rounded">IMAP</button>
                                <button type="button" @click="hostForm.incoming_protocol = 'pop3'; onIncomingProtocolChange()" :class="hostForm.incoming_protocol === 'pop3' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600'" class="px-2 py-0.5 rounded">POP3</button>
                            </div>
                        </div>
                        <input type="hidden" name="incoming_protocol" :value="hostForm.incoming_protocol">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Incoming Host</label>
                            <input type="text" name="imap_host" x-model="hostForm.imap_host" required class="w-full px-4 py-2 border border-slate-200 rounded-xl text-xs font-semibold bg-white" placeholder="imap.gmail.com">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Incoming Security</label>
                                <select name="imap_security" x-model="hostForm.imap_security" @change="onIncomingSecurityChange()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-semibold bg-white">
                                    <option value="ssl">SSL / TLS (Secure)</option>
                                    <option value="notls">No TLS / Plain</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">
                                    Incoming Port <span class="text-emerald-600" x-show="!hostForm.allow_custom_ports">(Auto)</span>
                                </label>
                                <div x-show="!hostForm.allow_custom_ports">
                                    <select name="imap_port" x-show="hostForm.incoming_protocol === 'imap'" :disabled="hostForm.allow_custom_ports || hostForm.incoming_protocol !== 'imap'" x-model.number="hostForm.imap_port" @change="onIncomingPortDropdownChange()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-semibold bg-white font-mono">
                                        <option :value="993">993 — IMAP SSL / TLS</option>
                                        <option :value="143">143 — IMAP No TLS</option>
                                    </select>
                                    <select name="imap_port" x-show="hostForm.incoming_protocol === 'pop3'" :disabled="hostForm.allow_custom_ports || hostForm.incoming_protocol !== 'pop3'" x-model.number="hostForm.imap_port" @change="onIncomingPortDropdownChange()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-semibold bg-white font-mono">
                                        <option :value="995">995 — POP3 SSL / TLS</option>
                                        <option :value="110">110 — POP3 No TLS</option>
                                    </select>
                                </div>
                                <div x-show="hostForm.allow_custom_ports">
                                    <input type="number" name="imap_port" :disabled="!hostForm.allow_custom_ports" x-model.number="hostForm.imap_port" min="1" max="65535" class="w-full px-3 py-2 border border-amber-300 rounded-xl text-xs font-semibold bg-white font-mono" placeholder="Port">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Port Override -->
                    <div class="flex items-center gap-2 p-3 bg-slate-50 rounded-xl">
                        <input type="checkbox" id="allow_custom_ports_idx" name="allow_custom_ports" value="1" x-model="hostForm.allow_custom_ports" class="rounded text-indigo-600">
                        <label for="allow_custom_ports_idx" class="text-xs font-bold text-slate-700 cursor-pointer">Advanced: Enable custom port override</label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <button type="button" @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Cancel</button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-md">Save Mail Host</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
