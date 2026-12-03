<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-600 flex items-center justify-center font-bold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                </div>
                {{ __('Create & Send Email') }}
            </h2>
            <a href="{{ route('home') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1.5 transition-colors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Inbox
            </a>
        </div>
    </x-slot>

    <!-- Custom Aesthetics CSS -->
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }
    </style>

    <div class="py-10 relative overflow-hidden" 
         x-data="{ 
            selectedTemplate: '', 
            subject: '{{ old('subject') }}', 
            body: `{{ old('body') }}`, 
            receiver: '{{ old('receiver_email') }}', 
            isDraft: false, 
            templates: {{ Js::from($templates) }},
            applyTemplate(templateId) {
                const t = this.templates.find(item => item.id == templateId);
                if (t) {
                    this.subject = t.subject;
                    this.body = t.body;
                }
            }
         }">
        <!-- Background Blobs -->
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-500/20 blur-[120px] rounded-full pointer-events-none hidden dark:block"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-500/20 blur-[120px] rounded-full pointer-events-none hidden dark:block"></div>
        
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 relative z-10">
            
            @if (session('status'))
                <div class="mb-6 px-4 py-3 glass rounded-xl border-l-4 border-emerald-500 flex items-center gap-3">
                    <svg class="text-emerald-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span class="text-sm font-bold text-slate-700 tracking-wide">{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 px-4 py-3 glass rounded-xl border-l-4 border-rose-500">
                    <div class="flex items-center gap-3 mb-1">
                        <svg class="text-rose-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span class="text-sm font-bold text-slate-800 tracking-wide">Please check form errors:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-600 font-semibold ml-6">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="glass rounded-[2rem] p-6 sm:p-10 shadow-2xl border border-white/60">
                <div class="flex items-center justify-between mb-8 pb-6 border-b border-slate-200/60">
                    <div>
                        <h3 class="text-2xl font-black text-slate-800 tracking-tight uppercase">Compose Email</h3>
                        <p class="text-xs text-slate-500 font-semibold mt-0.5">Draft or dispatch emails directly to your database and SMTP.</p>
                    </div>
                    
                    @if($templates->count() > 0)
                    <div class="flex items-center gap-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-indigo-600 select-none">Quick Template:</label>
                        <select x-model="selectedTemplate" @change="applyTemplate($event.target.value)" class="text-xs font-bold text-slate-700 bg-white/80 border border-indigo-200 rounded-xl px-3 py-1.5 focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm">
                            <option value="">-- Choose Template --</option>
                            @foreach($templates as $tmpl)
                                <option value="{{ $tmpl->id }}">{{ $tmpl->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>

                <form method="POST" action="{{ route('mails.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="is_draft" :value="isDraft ? 1 : 0">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Sender Email Address -->
                        <div class="space-y-1.5" x-data="{
                            selectedSender: '{{ old('sender_email', Auth::user()->email) }}',
                            open: false,
                            identities: [
                                {
                                    email: '{{ Auth::user()->email }}',
                                    name: '{{ Auth::user()->name }}'
                                },
                                @foreach($assignedEmails as $assigned)
                                {
                                    email: '{{ $assigned->email }}',
                                    name: '{{ $assigned->sender_name ?: Auth::user()->name }}'
                                },
                                @endforeach
                            ],
                            get current() {
                                return this.identities.find(i => i.email === this.selectedSender) || this.identities[0];
                            }
                        }">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-1 flex items-center justify-between">
                                <span class="flex items-center gap-1.5">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    From (Sender)
                                </span>
                            </label>
                            
                            <input type="hidden" name="sender_email" :value="selectedSender">

                            <div class="relative">
                                <button type="button" @click="open = !open" @click.away="open = false"
                                    class="w-full px-4 py-2.5 bg-white/70 dark:bg-slate-800/70 border border-slate-200 dark:border-white/10 rounded-2xl hover:border-indigo-400 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 dark:text-white shadow-sm flex items-center justify-between gap-3 text-left">
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate" x-text="current.email"></span>
                                    <div class="flex items-center gap-2 flex-shrink-0 text-slate-400">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="transition-transform" :class="open ? 'rotate-180 text-indigo-500' : ''"><polyline points="6 9 12 15 18 9"/></svg>
                                    </div>
                                </button>

                                <!-- Dropdown list -->
                                <div x-show="open" x-cloak x-transition
                                    class="absolute top-full left-0 mt-2 w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl shadow-xl z-50 overflow-hidden p-1.5 space-y-1">
                                    <template x-for="item in identities" :key="item.email">
                                        <button type="button" @click="selectedSender = item.email; open = false;"
                                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-all text-left"
                                            :class="item.email === selectedSender ? 'bg-indigo-50 dark:bg-indigo-500/15 border border-indigo-200/60 dark:border-indigo-500/30' : 'hover:bg-slate-50 dark:hover:bg-white/5 border border-transparent'">
                                            <span class="text-xs font-medium text-slate-800 dark:text-slate-100 truncate block"
                                                :class="item.email === selectedSender ? 'font-bold text-indigo-600 dark:text-indigo-400' : ''"
                                                x-text="item.email"></span>
                                            <div x-show="item.email === selectedSender" class="text-indigo-600 dark:text-indigo-400">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Recipient Email Address -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-1 flex items-center gap-1.5">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                To (Receiver Email) *
                            </label>
                            <div class="relative" x-data="{ customMode: false }">
                                <template x-if="!customMode">
                                    <div class="flex gap-2">
                                        <select x-model="receiver" name="receiver_email" required class="w-full px-4 py-3 bg-white/60 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm">
                                            <option value="" disabled selected>-- Select Corporate User --</option>
                                            @foreach($users as $usr)
                                                <option value="{{ $usr->email }}">{{ $usr->name }} ({{ $usr->email }})</option>
                                            @endforeach
                                        </select>
                                        <button type="button" @click="customMode = true" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold whitespace-nowrap transition-colors" title="Enter Custom Email">
                                            Custom
                                        </button>
                                    </div>
                                </template>
                                <template x-if="customMode">
                                    <div class="flex gap-2">
                                        <input type="email" name="receiver_email" x-model="receiver" required placeholder="recipient@company.com" class="w-full px-4 py-3 bg-white/60 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm">
                                        <button type="button" @click="customMode = false" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold whitespace-nowrap transition-colors" title="Select from List">
                                            List
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Subject -->
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-1">Email Subject</label>
                        <input type="text" name="subject" x-model="subject" placeholder="Enter email subject line..." class="w-full px-4 py-3 bg-white/60 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm">
                    </div>

                    <!-- Email Body -->
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-1">Email Content / Message</label>
                        <textarea name="body" x-model="body" rows="8" placeholder="Type your email message here (HTML or plain text supported)..." class="w-full px-4 py-3 bg-white/60 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-medium text-slate-800 shadow-sm custom-scrollbar"></textarea>
                    </div>

                    <!-- Attachments -->
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-1 flex items-center gap-1.5">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                            Attachments (Optional)
                        </label>
                        <input type="file" name="attachments[]" multiple class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all cursor-pointer bg-white/40 rounded-2xl p-2 border border-slate-200">
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200/60">
                        <button type="submit" @click="isDraft = true" class="px-6 py-3 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold uppercase tracking-widest text-[10px] transition-all flex items-center gap-2">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save as Draft
                        </button>
                        <button type="submit" @click="isDraft = false" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl uppercase tracking-widest text-[10px] transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95 flex items-center gap-2">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            Send & Save Email
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
