        <!-- Alpine.js Application -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <script>
            function mailApp() {
                return {
                    activeFolder: 'inbox',
                    activeView: new URLSearchParams(window.location.search).get('view') || 'mail',
                    isEmailModalOpen: false,
                    isHostModalOpen: false,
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
                    isUserModalOpen: false,
                    userModalMode: 'create', // 'create' or 'edit'
                    editingUser: { id: null, name: '', username: '', email_id: '' },
                    isTemplateModalOpen: false,
                    templateModalMode: 'create', // 'create' or 'edit'
                    editingTemplate: { id: null, title: '', subject: '', body: '' },
                    selectedMailId: null,
                    isComposeOpen: false,
                    isComposeMaximized: false,
                    sender_email: '{{ Auth::user()->email ?? '' }}',
                    currentUserId: {{ Auth::id() ?? 'null' }},
                    currentUserEmailId: {{ Auth::user()->email_id ?? 'null' }},
                    currentUserEmail: '{{ Auth::user()->email ?? '' }}',
                    currentUserName: '{{ Auth::user()->name ?? '' }}',
                    senderSearchQuery: '',
                    receiver_email: '',
                    subject: '',
                    body: '',
                    labels: [
                        { name: 'Work', color: 'bg-emerald-500' },
                        { name: 'Personal', color: 'bg-blue-500' },
                        { name: 'Clients', color: 'bg-purple-500' },
                        { name: 'Priority', color: 'bg-rose-500' }
                    ],
                    composeLabels: [],
                    isFocusMode: false,
                    showSuccessToast: false,
                    isSendingMail: false,
                    isSyncingMails: false,
                    isAiPanelOpen: false,
                    isAiLoading: false,
                    aiStatus: null,
                    aiOverviewData: null,
                    aiError: null,
                    aiQuestion: '',
                    aiChatHistory: [],
                    isAiChatLoading: false,
                    aiAbortController: null,
                    threadAiLoading: false,
                    threadAiSummary: null,
                    threadAiError: null,

                    searchQuery: '',
                    activeFilter: 'all',
                    isDateDropdownOpen: false,
                    isCustomDateModalOpen: false,
                    customStartDate: '',
                    customEndDate: '',
                    isPageLoaded: false,
                    storageUsage: 15,
                    templates: @json($templates ?? []),
                    assignedEmails: @json($assignedEmails ?? []),
                    emails: @json($emails ?? []),
                    emailSearchQuery: '',
                    emailFilterType: 'all',
                    isEmailPasteOpen: false,
                    emailPasteText: '',
                    newEmailRow: { email: '', password: '' },
                    isSavingEmail: false,
                    mailHosts: @json($mailHosts ?? []),
                    hostSearchQuery: '',
                    hostFilterType: 'all',
                    hostPage: 1,
                    hostPageSize: 15,
                    folders: [
                        { id: 'inbox', name: 'Inbox', icon: 'inbox', unread: 3 },
                        { id: 'sent', name: 'Sent', icon: 'send', unread: 0 },
                        { id: 'starred', name: 'Starred', icon: 'star', unread: 0 },
                        { id: 'drafts', name: 'Drafts', icon: 'draft', unread: 1 },
                        { id: 'trash', name: 'Trash', icon: 'trash', unread: 0 }
                    ],
                    mails: [],
                    replyParentId: null,
                    replyParentMail: null,
                    currentPage: 1,
                    perPage: 10,
                    get senderOptions() {
                        const list = [];
                        const seen = new Set();

                        const sources = [
                            ...(this.emails || []),
                            ...(this.assignedEmails || [])
                        ];

                        sources.forEach((ae) => {
                            if (!ae || !ae.email) return;
                            const isAssignedToThisUser = (this.currentUserEmailId && String(ae.id) === String(this.currentUserEmailId))
                                || (ae.user && String(ae.user.id) === String(this.currentUserId));
                            // Show email ONLY to that user
                            if (isAssignedToThisUser) {
                                const emailLower = ae.email.toLowerCase().trim();
                                if (!seen.has(emailLower)) {
                                    seen.add(emailLower);
                                    list.push({
                                        id: ae.id || emailLower,
                                        email: ae.email
                                    });
                                }
                            }
                        });

                        if (list.length === 0 && this.currentUserEmail) {
                            list.push({
                                id: 'primary',
                                email: this.currentUserEmail
                            });
                        }

                        return list;
                    },
                    get filteredSenderOptions() {
                        const q = (this.senderSearchQuery || '').toLowerCase().trim();
                        if (!q) return this.senderOptions;
                        return this.senderOptions.filter(opt =>
                            opt.email.toLowerCase().includes(q)
                        );
                    },
                    get currentSender() {
                        const options = this.senderOptions;
                        if (!options || options.length === 0) {
                            return {
                                email: this.currentUserEmail || 'me@domain.com'
                            };
                        }
                        if (this.sender_email) {
                            const match = options.find(o => o.email.toLowerCase() === this.sender_email.toLowerCase());
                            if (match) return match;
                        }
                        return options[0];
                    },
                    selectSender(opt) {
                        if (!opt) return;
                        this.sender_email = opt.email;
                    },
                    getThreadMails(mail) {
                        if (!mail) return [];
                        const threadId = mail.thread_id || mail.id;
                        const matches = this.mails.filter(m => {
                            const mThreadId = m.thread_id || m.id;
                            return (mThreadId === threadId) ||
                                (m.id === mail.id) ||
                                (m.parent_id && m.parent_id === mail.id) ||
                                (mail.parent_id && m.id === mail.parent_id);
                        });
                        const unique = [];
                        const seen = new Set();
                        for (const m of matches) {
                            if (!seen.has(m.id)) {
                                seen.add(m.id);
                                unique.push(m);
                            }
                        }
                        return unique.sort((a, b) => (a.timestamp || 0) - (b.timestamp || 0));
                    },
                    get totalPages() {
                        return Math.ceil(this.filteredMails.length / this.perPage) || 1;
                    },
                    get paginatedMails() {
                        const start = (this.currentPage - 1) * this.perPage;
                        return this.filteredMails.slice(start, start + this.perPage);
                    },
                    nextPage() {
                        if (this.currentPage < this.totalPages) this.currentPage++;
                    },
                    prevPage() {
                        if (this.currentPage > 1) this.currentPage--;
                    },
                    get filteredHosts() {
                        let list = this.mailHosts || [];
                        if (this.hostFilterType === 'ssl') {
                            list = list.filter(h => (h.imap_encryption || '').toLowerCase() === 'ssl');
                        } else if (this.hostFilterType === 'notls') {
                            list = list.filter(h => (h.imap_encryption || '').toLowerCase() === 'notls');
                        } else if (this.hostFilterType === 'gmail') {
                            list = list.filter(h => (h.imap_host || '').includes('gmail') || (h.smtp_host || '').includes('gmail'));
                        } else if (this.hostFilterType === 'mdimembrane') {
                            list = list.filter(h => (h.imap_host || '').includes('mdimembrane') || (h.smtp_host || '').includes('mdimembrane'));
                        }

                        if (this.hostSearchQuery && this.hostSearchQuery.trim()) {
                            const q = this.hostSearchQuery.toLowerCase().trim();
                            list = list.filter(h =>
                                String(h.id).includes(q) ||
                                (h.imap_host || '').toLowerCase().includes(q) ||
                                String(h.imap_port).includes(q) ||
                                (h.imap_encryption || '').toLowerCase().includes(q) ||
                                (h.smtp_host || '').toLowerCase().includes(q) ||
                                String(h.smtp_port).includes(q)
                            );
                        }
                        return list;
                    },
                    get paginatedHosts() {
                        if (this.hostPageSize === -1) return this.filteredHosts;
                        const start = (this.hostPage - 1) * this.hostPageSize;
                        return this.filteredHosts.slice(start, start + this.hostPageSize);
                    },
                    get totalHostPages() {
                        if (this.hostPageSize === -1 || this.filteredHosts.length === 0) return 1;
                        return Math.ceil(this.filteredHosts.length / this.hostPageSize);
                    },
                    nextHostPage() {
                        if (this.hostPage < this.totalHostPages) this.hostPage++;
                    },
                    prevHostPage() {
                        if (this.hostPage > 1) this.hostPage--;
                    },
                    getHostProviderBadge(host) {
                        const text = `${host.imap_host || ''} ${host.smtp_host || ''}`.toLowerCase();
                        if (text.includes('gmail')) return { name: 'Gmail / Google', bg: 'bg-red-500/10 text-red-500 border-red-500/20' };
                        if (text.includes('mdimembrane') || text.includes('mdmembrane')) return { name: 'MDI Membrane', bg: 'bg-indigo-500/10 text-indigo-500 border-indigo-500/20' };
                        if (text.includes('rotary')) return { name: 'Rotary Hospital', bg: 'bg-blue-500/10 text-blue-500 border-blue-500/20' };
                        if (text.includes('epicambala')) return { name: 'Epic Ambala', bg: 'bg-purple-500/10 text-purple-500 border-purple-500/20' };
                        if (text.includes('hostinger')) return { name: 'Hostinger', bg: 'bg-amber-500/10 text-amber-500 border-amber-500/20' };
                        if (text.includes('sskambala')) return { name: 'SSK Ambala', bg: 'bg-teal-500/10 text-teal-500 border-teal-500/20' };
                        return { name: 'Custom Server', bg: 'bg-slate-500/10 text-slate-500 border-slate-500/20' };
                    },
                    openHostModal() {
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
                        this.isHostModalOpen = true;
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
                    applyHostPreset(preset) {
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
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                            const res = await fetch('{{ route("mail-hosts.store") }}', {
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
                                this.mailHosts = data.hosts || [...this.mailHosts, data.host];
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
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                            const res = await fetch('{{ route("mail-hosts.bulk") }}', {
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
                                this.mailHosts = data.hosts;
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
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                            const res = await fetch('/mail-hosts/' + id, {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                }
                            });
                            const data = await res.json();
                            if (data.success) {
                                this.mailHosts = this.mailHosts.filter(h => h.id !== id);
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    },
                    get filteredEmails() {
                        let list = (this.emails && this.emails.length > 0) ? this.emails : (this.assignedEmails || []);
                        if (this.emailFilterType === 'assigned') {
                            list = list.filter(e => e.user || e.user_id || (this.users && this.users.some(u => u.email_id == e.id)));
                        } else if (this.emailFilterType === 'available') {
                            list = list.filter(e => !e.user && !e.user_id && !(this.users && this.users.some(u => u.email_id == e.id)));
                        }
                        if (!this.emailSearchQuery || !this.emailSearchQuery.trim()) {
                            return list;
                        }
                        const q = this.emailSearchQuery.toLowerCase().trim();
                        return list.filter(e => {
                            const email = (e.email || '').toLowerCase();
                            // Search by assigned user name or username if relation is loaded, or lookup from this.users
                            let userName = '';
                            if (e.user) {
                                userName = (e.user.name || '') + ' ' + (e.user.username || '');
                            } else if (this.users) {
                                const assignedUser = this.users.find(u => u.email_id == e.id);
                                if (assignedUser) {
                                    userName = (assignedUser.name || '') + ' ' + (assignedUser.username || '');
                                }
                            }
                            const senderName = (e.sender_name || '').toLowerCase();
                            const host = (e.smtp_host || e.imap_host || (e.mail_host ? (e.mail_host.imap_host || e.mail_host.smtp_host) : '')).toLowerCase();
                            return email.includes(q) || userName.toLowerCase().includes(q) || senderName.includes(q) || host.includes(q);
                        });
                    },
                    async saveInlineEmail() {
                        if (!this.newEmailRow.email || !this.newEmailRow.email.trim()) return;
                        this.isSavingEmail = true;
                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                            const res = await fetch('{{ route("emails.store") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify({
                                    email: this.newEmailRow.email.trim(),
                                    password: this.newEmailRow.password ? this.newEmailRow.password.trim() : null,
                                    smtp_host: 'smtp.gmail.com',
                                    smtp_port: 587,
                                    smtp_encryption: 'tls',
                                    imap_host: 'imap.gmail.com',
                                    imap_port: 993,
                                    imap_encryption: 'ssl',
                                    redirect_to: '/?view=emails'
                                })
                            });
                            const data = await res.json();
                            if (data.success) {
                                if (data.emails) {
                                    this.assignedEmails = data.emails;
                                    this.emails = data.emails;
                                } else if (data.email) {
                                    this.assignedEmails = [data.email, ...this.assignedEmails];
                                    this.emails = [data.email, ...(this.emails || [])];
                                }
                                this.newEmailRow = { email: '', password: '' };
                                this.activeView = 'emails';
                                window.history.replaceState(null, '', '?view=emails');
                            } else {
                                alert(data.message || (data.errors ? Object.values(data.errors).flat().join('\n') : 'Error saving email'));
                            }
                        } catch (e) {
                            console.error(e);
                            alert('Network error while saving email.');
                        } finally {
                            this.isSavingEmail = false;
                        }
                    },
                    async submitEmailModal(event) {
                        const form = event.target;
                        const formData = new FormData(form);
                        const email = formData.get('email');
                        const password = formData.get('password');
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                        try {
                            const res = await fetch('{{ route("emails.store") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify({
                                    email: email,
                                    password: password || null,
                                    redirect_to: '/?view=emails'
                                })
                            });
                            const data = await res.json();
                            if (data.success) {
                                if (data.emails) {
                                    this.assignedEmails = data.emails;
                                    this.emails = data.emails;
                                } else if (data.email) {
                                    this.assignedEmails = [data.email, ...this.assignedEmails];
                                    this.emails = [data.email, ...(this.emails || [])];
                                }
                                this.isEmailModalOpen = false;
                                form.reset();
                                this.activeView = 'emails';
                                window.history.replaceState(null, '', '?view=emails');
                            } else {
                                alert(data.message || 'Error saving email address');
                            }
                        } catch (e) {
                            form.submit();
                        }
                    },
                    async deleteEmail(id) {
                        if (!confirm('Are you sure you want to remove this email address?')) return;
                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                            const res = await fetch('{{ url("emails") }}/' + id, {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                }
                            });
                            const data = await res.json();
                            if (data.success && data.emails) {
                                this.assignedEmails = data.emails;
                                this.emails = data.emails;
                            } else {
                                this.assignedEmails = (this.assignedEmails || []).filter(e => e.id !== id);
                                this.emails = (this.emails || []).filter(e => e.id !== id);
                            }
                            this.activeView = 'emails';
                            window.history.replaceState(null, '', '?view=emails');
                        } catch (e) {
                            console.error(e);
                            this.assignedEmails = (this.assignedEmails || []).filter(e => e.id !== id);
                            this.emails = (this.emails || []).filter(e => e.id !== id);
                            this.activeView = 'emails';
                            window.history.replaceState(null, '', '?view=emails');
                        }
                    },
                    async importPastedEmails() {
                        if (!this.emailPasteText || !this.emailPasteText.trim()) return;
                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                            const res = await fetch('{{ route("assigned-emails.bulk") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify({ raw_data: this.emailPasteText })
                            });
                            const data = await res.json();
                            if (data.success) {
                                this.assignedEmails = data.emails || this.assignedEmails;
                                this.emailPasteText = '';
                                this.isEmailPasteOpen = false;
                                this.activeView = 'emails';
                                window.history.replaceState(null, '', '?view=emails');
                                alert(data.message || 'Emails imported successfully!');
                            } else {
                                alert(data.message || 'Error importing emails');
                            }
                        } catch (e) {
                            console.error(e);
                            alert('Failed to import emails.');
                        }
                    },
                    getDateFilterLabel() {
                        switch (this.activeFilter) {
                            case 'today': return 'Today';
                            case 'week': return 'Last 7 Days';
                            case 'month': return 'Last 30 Days';
                            case 'older_month': return 'Older than 1 Month';
                            case 'older_6months': return 'Older than 6 Months';
                            case 'custom': return 'Custom Range';
                            default: return 'Anytime';
                        }
                    },
                    selectedFiles: [],
                    handleFileSelect(event) {
                        if (event.target.files && event.target.files.length > 0) {
                            const files = Array.from(event.target.files);
                            this.selectedFiles = [...this.selectedFiles, ...files];
                        }
                    },
                    removeSelectedFile(index) {
                        this.selectedFiles.splice(index, 1);
                    },
                    formatFileSize(bytes) {
                        if (!bytes) return '0 B';
                        const k = 1024;
                        const sizes = ['B', 'KB', 'MB', 'GB'];
                        const i = Math.floor(Math.log(bytes) / Math.log(k));
                        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
                    },
                    formatMailTime(mail) {
                        if (!mail) return '';
                        if (!mail.timestamp) return mail.time || '';
                        const date = new Date(mail.timestamp);
                        const now = new Date();
                        const isToday = date.toDateString() === now.toDateString();
                        const timeStr = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                        if (isToday) {
                            return timeStr;
                        }
                        const isThisYear = date.getFullYear() === now.getFullYear();
                        const dateStr = isThisYear
                            ? date.toLocaleDateString([], { month: 'short', day: 'numeric' })
                            : date.toLocaleDateString([], { month: 'short', day: 'numeric', year: 'numeric' });
                        return `${dateStr}, ${timeStr}`;
                    },
                    closeCompose() {
                        this.isComposeOpen = false;
                        setTimeout(() => {
                            this.replyParentId = null;
                            this.replyParentMail = null;
                            this.receiver_email = '';
                            this.subject = '';
                            this.body = '';
                            this.selectedFiles = [];
                        }, 350);
                    },

                    async init() {
                        setTimeout(() => { this.isPageLoaded = true; }, 1000);
                        this.$watch('searchQuery', () => this.currentPage = 1);
                        this.$watch('activeFolder', () => {
                            this.currentPage = 1;
                            this.aiOverviewData = null;
                            this.aiChatHistory = [];
                        });
                        this.$watch('activeFilter', () => this.currentPage = 1);
                        this.$watch('activeView', (val) => {
                            if (val && val !== 'mail') {
                                window.history.replaceState(null, '', '?view=' + val);
                            } else {
                                window.history.replaceState(null, '', window.location.pathname);
                            }
                        });

                        this.$watch('selectedMailId', (value) => {
                            if (!value) this.isFocusMode = false;
                            this.threadAiSummary = null;
                            this.threadAiError = null;
                        });
                        try {
                            const response = await fetch('/mails/all', {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            });

                            if (response.ok) {
                                const resData = await response.json();
                                if (resData.success && resData.data) {
                                    this.mails = resData.data;
                                }
                            }
                        } catch (e) {
                            console.error('Error fetching mails', e);
                        } finally {
                            this.isPageLoaded = true;
                        }
                    },
                    async syncMails() {
                        if (this.isSyncingMails) return;
                        this.isSyncingMails = true;
                        this.isPageLoaded = false;
                        try {
                            const response = await fetch('/mails/sync', {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            });

                            if (response.ok) {
                                const resData = await response.json();
                                if (resData.success && resData.data) {
                                    this.mails = resData.data;
                                }
                            }
                        } catch (e) {
                            console.error('Error syncing mails', e);
                        } finally {
                            this.isSyncingMails = false;
                            this.isPageLoaded = true;
                        }
                    },
                    getIcon(type) {
                        const icons = {
                            inbox: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>',
                            send: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>',
                            star: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
                            draft: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>',
                            trash: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>'
                        };
                        return icons[type] || '';
                    },
                    get filteredMails() {
                        const threadMap = new Map();
                        for (const mail of this.mails) {
                            const tId = mail.thread_id || mail.id;
                            if (!threadMap.has(tId)) {
                                threadMap.set(tId, []);
                            }
                            threadMap.get(tId).push(mail);
                        }

                        const threadSummaries = [];

                        for (const [threadId, msgs] of threadMap.entries()) {
                            msgs.sort((a, b) => (a.timestamp || 0) - (b.timestamp || 0));
                            const latestMail = msgs[msgs.length - 1];

                            let inFolder = false;
                            if (this.activeFolder === 'inbox') {
                                inFolder = msgs.some(m => m.folder === 'inbox' || (m.receiver_email && m.receiver_email.toLowerCase().includes('admin')));
                            } else if (this.activeFolder === 'sent') {
                                inFolder = msgs.some(m => m.folder === 'sent' || m.sender === 'Me' || m.sender_name === 'Me');
                            } else if (this.activeFolder === 'drafts') {
                                inFolder = msgs.some(m => m.folder === 'drafts' || m.is_draft);
                            } else if (this.activeFolder === 'trash') {
                                inFolder = msgs.some(m => m.folder === 'trash');
                            } else if (this.activeFolder === 'starred') {
                                inFolder = msgs.some(m => m.isFavorite);
                            } else {
                                inFolder = true;
                            }

                            if (!inFolder) continue;

                            const searchLower = (this.searchQuery || '').toLowerCase();
                            const matchesSearch = !searchLower || msgs.some(m =>
                                (m.sender || '').toLowerCase().includes(searchLower) ||
                                (m.sender_name || '').toLowerCase().includes(searchLower) ||
                                (m.subject || '').toLowerCase().includes(searchLower) ||
                                (m.preview || '').toLowerCase().includes(searchLower)
                            );

                            if (!matchesSearch) continue;

                            let matchesFilter = true;
                            if (this.activeFilter === 'unread') matchesFilter = msgs.some(m => !m.isRead);
                            if (this.activeFilter === 'starred') matchesFilter = msgs.some(m => m.isFavorite);
                            if (this.activeFilter === 'attachments') matchesFilter = msgs.some(m => m.hasAttachments);

                            if (this.activeFilter === 'today') {
                                const startOfDay = new Date().setHours(0, 0, 0, 0);
                                matchesFilter = msgs.some(m => (m.timestamp || 0) >= startOfDay);
                            }
                            if (this.activeFilter === 'week') {
                                const lastWeek = new Date().getTime() - (7 * 24 * 60 * 60 * 1000);
                                matchesFilter = msgs.some(m => (m.timestamp || 0) >= lastWeek);
                            }
                            if (this.activeFilter === 'month') {
                                const lastMonth = new Date().getTime() - (30 * 24 * 60 * 60 * 1000);
                                matchesFilter = msgs.some(m => (m.timestamp || 0) >= lastMonth);
                            }
                            if (this.activeFilter === 'older_month') {
                                const lastMonth = new Date().getTime() - (30 * 24 * 60 * 60 * 1000);
                                matchesFilter = msgs.some(m => (m.timestamp || 0) < lastMonth);
                            }
                            if (this.activeFilter === 'older_6months') {
                                const last6Months = new Date().getTime() - (180 * 24 * 60 * 60 * 1000);
                                matchesFilter = msgs.some(m => (m.timestamp || 0) < last6Months);
                            }
                            if (this.activeFilter === 'custom') {
                                if (this.customStartDate && this.customEndDate) {
                                    const start = new Date(this.customStartDate).setHours(0, 0, 0, 0);
                                    const end = new Date(this.customEndDate).setHours(23, 59, 59, 999);
                                    matchesFilter = msgs.some(m => (m.timestamp || 0) >= start && (m.timestamp || 0) <= end);
                                }
                            }

                            if (!matchesFilter) continue;

                            const names = [];
                            for (const m of msgs) {
                                const nameStr = (m.sender === 'Me' || m.sender_name === 'Me') ? 'me' : (m.sender_name || m.sender);
                                if (nameStr && !names.includes(nameStr)) names.push(nameStr);
                            }
                            const participantsText = names.join(', ');

                            threadSummaries.push({
                                id: latestMail.id,
                                thread_id: threadId,
                                threadCount: msgs.length,
                                sender: participantsText,
                                sender_name: participantsText,
                                sender_email: latestMail.sender_email,
                                subject: latestMail.subject,
                                preview: latestMail.preview,
                                body: latestMail.body,
                                time: latestMail.time,
                                fullDate: latestMail.fullDate,
                                timestamp: latestMail.timestamp,
                                isRead: msgs.every(m => m.isRead),
                                isFavorite: msgs.some(m => m.isFavorite),
                                hasAttachments: msgs.some(m => m.hasAttachments),
                                attachments: latestMail.attachments,
                                folder: latestMail.folder,
                                tags: latestMail.tags || [],
                                latestMail: latestMail
                            });
                        }

                        return threadSummaries.sort((a, b) => (b.timestamp || 0) - (a.timestamp || 0));
                    },
                    get selectedMail() {
                        return this.mails.find(mail => mail.id === this.selectedMailId);
                    },
                    selectMail(mail) {
                        const targetMail = mail.latestMail || mail;
                        this.selectedMailId = targetMail.id;
                        if (!targetMail.isRead) {
                            targetMail.isRead = true; // Optimistic update
                            fetch(`/mails/${targetMail.id}/read`, {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            }).catch(e => console.error('Error marking mail as read:', e));
                        }
                    },
                    getCsrfToken() {
                        const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/);
                        if (match) return decodeURIComponent(match[1]);
                        return '{{ csrf_token() }}';
                    },
                    async checkAiStatus() {
                        try {
                            const res = await fetch('/ai/status', {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                credentials: 'same-origin'
                            });
                            if (res.ok) {
                                const json = await res.json();
                                this.aiStatus = json.data || null;
                            }
                        } catch (e) {
                            this.aiStatus = { online: false, error: e.message };
                        }
                    },
                    async toggleAiChatbot() {
                        this.isAiPanelOpen = !this.isAiPanelOpen;
                        if (this.isAiPanelOpen && !this.aiStatus) {
                            await this.checkAiStatus();
                        }
                    },
                    async openAiOverview() {
                        this.isAiPanelOpen = true;
                        await this.checkAiStatus();
                        if (!this.aiOverviewData) {
                            await this.generateMailboxOverview();
                        }
                    },
                    stopAiChat() {
                        if (this.aiAbortController) {
                            this.aiAbortController.abort();
                            this.aiAbortController = null;
                        }
                        this.isAiChatLoading = false;
                        this.isAiLoading = false;
                    },
                    async generateMailboxOverview() {
                        if (this.isAiLoading) return;
                        this.isAiLoading = true;
                        this.aiError = null;
                        this.aiAbortController = new AbortController();
                        try {
                            const mailIds = this.filteredMails.slice(0, 12).map(m => (m.latestMail ? m.latestMail.id : m.id));
                            const res = await fetch('/ai/overview', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-XSRF-TOKEN': this.getCsrfToken()
                                },
                                credentials: 'same-origin',
                                signal: this.aiAbortController.signal,
                                body: JSON.stringify({
                                    folder: this.activeFolder || 'inbox',
                                    mail_ids: mailIds
                                })
                            });
                            const json = await res.json().catch(() => ({}));
                            if (res.ok && json.success) {
                                this.aiOverviewData = json.data;
                            } else {
                                this.aiError = json.message || 'Failed to generate AI overview.';
                            }
                        } catch (e) {
                            if (e.name !== 'AbortError') {
                                this.aiError = 'AI Agent error: ' + e.message;
                            }
                        } finally {
                            this.isAiLoading = false;
                            this.aiAbortController = null;
                        }
                    },
                    scrollAiChatToBottom() {
                        this.$nextTick(() => {
                            if (this.$refs.aiChatScroll) {
                                this.$refs.aiChatScroll.scrollTop = this.$refs.aiChatScroll.scrollHeight;
                            }
                        });
                    },
                    async askAiAgent() {
                        const q = (this.aiQuestion || '').trim();
                        if (!q || this.isAiChatLoading) return;
                        const priorHistory = this.aiChatHistory.slice(-6).map(m => ({ role: m.role, text: m.text }));
                        this.aiChatHistory.push({ role: 'user', text: q });
                        this.aiQuestion = '';
                        this.isAiChatLoading = true;
                        this.scrollAiChatToBottom();

                        const agentIdx = this.aiChatHistory.push({ role: 'agent', text: '', emailMap: [] }) - 1;
                        this.aiAbortController = new AbortController();
                        let rawBuffer = '';
                        try {
                            const mailIds = this.filteredMails.slice(0, 12).map(m => (m.latestMail ? m.latestMail.id : m.id));
                            const res = await fetch('/ai/chat/stream', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'text/plain',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-XSRF-TOKEN': this.getCsrfToken()
                                },
                                credentials: 'same-origin',
                                signal: this.aiAbortController.signal,
                                body: JSON.stringify({
                                    folder: this.activeFolder || 'inbox',
                                    mail_ids: mailIds,
                                    question: q,
                                    history: priorHistory
                                })
                            });

                            if (!res.ok || !res.body) {
                                const errText = await res.text().catch(() => '');
                                this.aiChatHistory[agentIdx].text = errText || 'Unable to answer right now.';
                                return;
                            }

                            const reader = res.body.getReader();
                            const decoder = new TextDecoder();
                            while (true) {
                                const { done, value } = await reader.read();
                                if (done) break;
                                const chunk = decoder.decode(value, { stream: true });
                                if (chunk) {
                                    rawBuffer += chunk;
                                    const markerIdx = rawBuffer.indexOf('\n__EMAIL_MAP__:');
                                    if (markerIdx !== -1) {
                                        this.aiChatHistory[agentIdx].text = rawBuffer.slice(0, markerIdx);
                                        const jsonStr = rawBuffer.slice(markerIdx + '\n__EMAIL_MAP__:'.length).trim();
                                        try {
                                            this.aiChatHistory[agentIdx].emailMap = JSON.parse(jsonStr);
                                        } catch (_) {}
                                    } else {
                                        this.aiChatHistory[agentIdx].text = rawBuffer;
                                    }
                                    this.scrollAiChatToBottom();
                                }
                            }
                            if (!this.aiChatHistory[agentIdx].text.trim()) {
                                this.aiChatHistory[agentIdx].text = 'No response from agent.';
                            }
                        } catch (e) {
                            if (e.name === 'AbortError') {
                                if (!this.aiChatHistory[agentIdx].text.trim()) {
                                    this.aiChatHistory[agentIdx].text = 'Stopped.';
                                }
                            } else {
                                this.aiChatHistory[agentIdx].text = 'Error: ' + e.message;
                            }
                        } finally {
                            this.isAiChatLoading = false;
                            this.aiAbortController = null;
                            this.scrollAiChatToBottom();
                        }
                    },
                    getMentionedEmails(msg) {
                        if (!msg || !msg.text) return [];
                        const matches = [...msg.text.matchAll(/\bEmail\s+(\d+)\b/gi)];
                        if (matches.length === 0) return [];
                        const seen = new Set();
                        const results = [];
                        for (const m of matches) {
                            const num = parseInt(m[1], 10);
                            if (seen.has(num)) continue;
                            seen.add(num);
                            let entry = (msg.emailMap || []).find(e => Number(e.num) === num);
                            if (!entry && this.filteredMails && this.filteredMails[num - 1]) {
                                const fm = this.filteredMails[num - 1];
                                const target = fm.latestMail || fm;
                                entry = {
                                    num,
                                    id: target.id,
                                    subject: target.subject || '(No Subject)',
                                    sender: target.sender_name || target.sender || 'Email'
                                };
                            }
                            if (entry && entry.id) {
                                results.push(entry);
                            }
                        }
                        return results;
                    },
                    openMailFromAi(mailId) {
                        if (!mailId) return;
                        const found = this.mails.find(m => Number(m.id) === Number(mailId));
                        if (found) {
                            this.activeView = 'mail';
                            this.selectMail(found);
                        }
                    },
                    async generateThreadOverview(mail) {
                        if (!mail || this.threadAiLoading) return;
                        this.threadAiLoading = true;
                        this.threadAiError = null;
                        try {
                            const res = await fetch(`/ai/mails/${mail.id}/overview`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-XSRF-TOKEN': this.getCsrfToken()
                                },
                                credentials: 'same-origin',
                                body: JSON.stringify({})
                            });
                            const json = await res.json().catch(() => ({}));
                            if (res.ok && json.success) {
                                this.threadAiSummary = json.data;
                            } else {
                                this.threadAiError = json.message || 'Failed to summarize this email.';
                            }
                        } catch (e) {
                            this.threadAiError = 'AI Summary error: ' + e.message;
                        } finally {
                            this.threadAiLoading = false;
                        }
                    },
                    applySuggestedReply(replyText) {
                        if (!replyText) return;
                        if (this.$refs.quickReplyInput) {
                            this.$refs.quickReplyInput.value = replyText;
                            this.$refs.quickReplyInput.focus();
                        } else if (this.selectedMail) {
                            this.replyToMail(this.selectedMail);
                            this.body = replyText;
                        }
                    },
                    toggleStar(mail) {
                        const targetMail = mail.latestMail || mail;
                        const newStarred = !mail.isFavorite;

                        mail.isFavorite = newStarred;
                        if (targetMail) targetMail.isFavorite = newStarred;

                        const threadMails = this.getThreadMails(targetMail || mail);
                        for (const m of threadMails) {
                            m.isFavorite = newStarred;
                        }

                        for (const m of this.mails) {
                            if ((m.thread_id && m.thread_id === (mail.thread_id || mail.id)) || m.id === mail.id) {
                                m.isFavorite = newStarred;
                            }
                        }

                        const targetId = targetMail ? targetMail.id : mail.id;
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        fetch(`/mails/${targetId}/toggle-starred`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            credentials: 'same-origin'
                        }).catch(e => console.error('Error toggling starred status:', e));
                    },
                    replyToMail(mail) {
                        if (!mail) return;
                        this.replyParentId = mail.id;
                        this.replyParentMail = mail;
                        this.receiver_email = (mail.sender === 'Me' || mail.sender_name === 'Me') ? (mail.receiver_email || mail.receiver) : (mail.sender_email || mail.sender);
                        const cleanSubject = mail.subject || '';
                        this.subject = cleanSubject.toLowerCase().startsWith('re:') ? cleanSubject : `Re: ${cleanSubject}`;
                        this.body = `\n\n-------------------\nOn ${mail.fullDate}, ${mail.sender_name || mail.sender} wrote:\n${mail.preview || ''}`;
                        if (mail.receiver_email) {
                            const matchingSender = this.senderOptions.find(o => o.email.toLowerCase() === mail.receiver_email.toLowerCase());
                            if (matchingSender) {
                                this.sender_email = matchingSender.email;
                            }
                        }
                        this.isComposeOpen = true;
                    },
                    async sendMail(isQuickReply = false, targetParentMail = null) {
                        if (this.isSendingMail) return;
                        this.isSendingMail = true;
                        try {
                            let parentMailToUse = targetParentMail;
                            if (!parentMailToUse && isQuickReply && this.selectedMail) {
                                const thread = this.getThreadMails(this.selectedMail);
                                parentMailToUse = thread.length > 0 ? thread[thread.length - 1] : this.selectedMail;
                            }

                            let toEmail = this.receiver_email;
                            if (isQuickReply && parentMailToUse) {
                                toEmail = (parentMailToUse.sender === 'Me' || parentMailToUse.sender_name === 'Me') ? (parentMailToUse.receiver_email || parentMailToUse.receiver) : (parentMailToUse.sender_email || parentMailToUse.sender);
                            }

                            const quickReplyText = (isQuickReply && this.$refs.quickReplyInput) ? this.$refs.quickReplyInput.value.trim() : '';
                            if (isQuickReply && !quickReplyText) {
                                alert('Please type a reply message before sending.');
                                this.isSendingMail = false;
                                return;
                            }

                            const parentId = parentMailToUse ? parentMailToUse.id : (this.replyParentId || null);

                            const subjectText = this.subject || (isQuickReply && parentMailToUse ? (parentMailToUse.subject.toLowerCase().startsWith('re:') ? parentMailToUse.subject : `Re: ${parentMailToUse.subject}`) : '');
                            const bodyText = (isQuickReply ? quickReplyText : this.body) || '';

                            function getCookie(name) {
                                const value = `; ${document.cookie}`;
                                const parts = value.split(`; ${name}=`);
                                if (parts.length === 2) return decodeURIComponent(parts.pop().split(';').shift());
                                return '';
                            }

                            const formData = new FormData();
                            formData.append('receiver_email', toEmail);
                            formData.append('sender_email', this.sender_email || (this.currentSender ? this.currentSender.email : ''));
                            formData.append('subject', subjectText);
                            formData.append('body', bodyText);
                            formData.append('is_draft', '0');
                            if (parentId) {
                                formData.append('parent_id', parentId);
                            }

                            if (!isQuickReply && this.selectedFiles && this.selectedFiles.length > 0) {
                                for (let i = 0; i < this.selectedFiles.length; i++) {
                                    formData.append('attachments[]', this.selectedFiles[i]);
                                }
                            }

                            const response = await fetch('/mails', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-XSRF-TOKEN': getCookie('XSRF-TOKEN')
                                },
                                body: formData,
                                credentials: 'same-origin'
                            });

                            if (response.ok) {
                                const resData = await response.json().catch(() => ({}));
                                const newMail = resData.data || {};

                                const calcThreadId = newMail.thread_id || (parentMailToUse ? (parentMailToUse.thread_id || parentMailToUse.id) : (newMail.id || Date.now()));

                                const mailObj = {
                                    id: newMail.id || Date.now(),
                                    parent_id: parentId,
                                    thread_id: calcThreadId,
                                    sender: newMail.sender_name || (this.currentSender ? this.currentSender.name : 'Me'),
                                    sender_name: newMail.sender_name || (this.currentSender ? this.currentSender.name : 'Me'),
                                    sender_email: newMail.sender_email || this.sender_email || (this.currentSender ? this.currentSender.email : ''),
                                    receiver: toEmail,
                                    receiver_name: toEmail,
                                    receiver_email: toEmail,
                                    subject: subjectText || '(No Subject)',
                                    preview: bodyText ? bodyText.substring(0, 100) + '...' : '',
                                    body: bodyText || '',
                                    time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                                    fullDate: new Date().toLocaleString([], { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' }),
                                    timestamp: new Date().getTime(),
                                    isRead: true,
                                    isFavorite: false,
                                    hasAttachments: newMail.has_attachments || (!isQuickReply && this.selectedFiles && this.selectedFiles.length > 0),
                                    attachments: newMail.attachments || [],
                                    folder: 'sent',
                                    parent_mail: parentMailToUse ? {
                                        id: parentMailToUse.id,
                                        sender_name: parentMailToUse.sender_name || parentMailToUse.sender,
                                        sender_email: parentMailToUse.sender_email || parentMailToUse.sender,
                                        subject: parentMailToUse.subject,
                                        preview: parentMailToUse.preview || '',
                                        fullDate: parentMailToUse.fullDate || '',
                                    } : null,
                                    tags: []
                                };
                                this.mails.push(mailObj);

                                this.showSuccessToast = true;
                                this.replyParentId = null;
                                this.replyParentMail = null;
                                if (isQuickReply && this.$refs.quickReplyInput) {
                                    this.$refs.quickReplyInput.value = '';
                                } else {
                                    this.closeCompose();
                                }

                                setTimeout(() => this.showSuccessToast = false, 4000);
                            } else {
                                const errorData = await response.json().catch(() => ({}));
                                alert(errorData.message || 'Failed to send reply.');
                            }
                        } catch (error) {
                            console.error(error);
                            alert('Error sending mail: ' + error.message);
                        } finally {
                            this.isSendingMail = false;
                        }
                    }
                }
            }
        </script>
